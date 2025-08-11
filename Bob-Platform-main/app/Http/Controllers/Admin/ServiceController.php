<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Services\CreateGroupRequest;
use App\Http\Requests\Admin\Services\CreateRequest;
use App\Http\Requests\Admin\Services\UpdateGroupRequest;
use App\Http\Requests\Admin\Services\UpdateRequest;
use App\Models\Service;
use App\Models\ServiceGroup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceController extends Controller
{

    private $model;
    private $groupModel;

    public function __construct(Service $model, ServiceGroup $groupModel)
    {
        $this->model = $model;
        $this->groupModel = $groupModel;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = $this->model::all();
        $groups = $this->groupModel::all();
        return view('admin.services.index', compact('services', 'groups'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = $this->groupModel::all();

        if ($groups->isEmpty()) {
            return back()->withNotify(MessageHelper::notify('warning', 'You do not have any groups. Please create one before adding a new service.'));
        }
        return view('admin.services.create', compact('groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(CreateRequest $request)
    {
        try {
            $folder = 'services/images'; // Desired storage path
            if (App::environment('local')) {
                $disk = 'public'; // Local storage
                $urlPrefix = '/storage'; // Local storage public URL prefix
            } else {
                $disk = 'do'; // DigitalOcean Spaces
                $urlPrefix = env('DO_URL'); // Ensure proper URL for DigitalOcean Spaces
            }
            $imagePath = null; // Default to null
            // Handle image upload if present
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $fileName = Str::uuid() . '.' . $image->getClientOriginalExtension(); // Preserve the extension
                // Store the image
                Storage::disk($disk)->put(
                    "{$folder}/{$fileName}",
                    file_get_contents($image->getRealPath()), // Ensure correct file path
                    [
                        'visibility' => 'public',
                        'ContentType' => $image->getMimeType(), // Set MIME type explicitly
                    ]
                );
                // Construct the correct image path
                if ($disk === 'public') {
                    $imagePath = "{$urlPrefix}/{$folder}/{$fileName}";
                } else {
                    $imagePath = Storage::disk($disk)->url("{$folder}/{$fileName}");
                }
            }
            // Save the service with the image path
            $newService = new $this->model();
            $newService->name = $request->name;
            $newService->image = $fileName; // Correctly assign the image path
            $newService->group_id = $request->group_id;
            $newService->status = $request->status ? $this->model::ACTIVE : $this->model::INACTIVE;
            $newService->save();
            return redirect()->back()->withNotify(MessageHelper::notify('success', 'Service was created successfully.'));
        } catch (Exception $e) {
            return back()->withNotify(MessageHelper::notify('error', $e->getMessage())); // Provide error message for debugging
        }
    }

    /**
     * Display the specified resource.
     */

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $service = $this->model::findOrFail($id);
        $groups = $this->groupModel::all();
        return view('admin.services.edit', compact('service', 'groups'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateRequest $request)
{
    try {
        $service = $this->model::findOrFail($request->id);

        $folder = 'services/images'; // Desired storage path
        if (App::environment('local')) {
            $disk = 'public'; // Local storage
            $urlPrefix = '/storage'; // Local storage public URL prefix
        } else {
            $disk = 'do'; // DigitalOcean Spaces
            $urlPrefix = env('DO_URL'); // Ensure proper URL for DigitalOcean Spaces
        }

        $imagePath = $service->image; // Keep the existing image by default

        // Handle image upload if present
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = Str::uuid() . '.' . $image->getClientOriginalExtension(); // Preserve the extension

            // Store the image
            Storage::disk($disk)->put(
                "{$folder}/{$fileName}",
                file_get_contents($image->getRealPath()), // Ensure correct file path
                [
                    'visibility' => 'public',
                    'ContentType' => $image->getMimeType(), // Set MIME type explicitly
                ]
            );

            // Construct the correct image path
            if ($disk === 'public') {
                $imagePath = "{$urlPrefix}/{$folder}/{$fileName}";
            } else {
                $imagePath = Storage::disk($disk)->url("{$folder}/{$fileName}");
            }

            // Optionally delete the old image if needed (Ensure you handle this safely)
            if ($service->image) {
                $oldImagePath = str_replace($urlPrefix, '', $service->image); // Remove the URL prefix
                Storage::disk($disk)->delete($oldImagePath);
            }
        }

        // Update service details
        $service->update([
            'name' => $request->name,
            'image' => $fileName,
            'group_id' => $request->group_id,
            'status' => $request->status ? $this->model::ACTIVE : $this->model::INACTIVE,
        ]);

        return redirect()->back()->withNotify(MessageHelper::notify('success', 'Service was updated successfully.'));
    } catch (Exception $e) {
        return redirect()->back()->withNotify(MessageHelper::notify('error', $e->getMessage())); // Provide error message for debugging
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $service = $this->model::findOrFail($id);

            if ($service->image) {
                Storage::delete('public/images/services/' . $service->image);
            }

            $service->delete();

            return back()->withNotify(MessageHelper::notify('success', 'Service was deleted successfully.'));
        } catch (Exception $e) {
            return back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function addGroup(CreateGroupRequest $request)
    {

        try {
            $new = new $this->groupModel();
            $new->name = $request->name;
            $new->status = $request->status ? $this->groupModel::ACTIVE : $this->groupModel::INACTIVE;
            $new->save();
            return back()->withNotify(MessageHelper::notify('success', 'Service Group was created successfully.'));
        } catch (Exception $e) {
            return back()->withNotify(MessageHelper::notify('error'));
        }
    }

    public function updateGroup(UpdateGroupRequest $request, $id)
    {
        try {

            $group = $this->groupModel::find($id);
            $group->name = $request->name;
            $group->status = $request->status ? $this->groupModel::ACTIVE : $this->groupModel::INACTIVE;
            $group->save();

            return back()->withNotify(MessageHelper::notify('success', 'Service Group was updated successfully.'));
        } catch (Exception $e) {

            return back()->withNotify(MessageHelper::notify('erorr'));
        }
    }

    public function destroyGroup($id)
    {
        try {
            $group = $this->groupModel::find($id);

            $group->delete();
            return back()->withNotify(MessageHelper::notify('success', 'Service Group was deleted successfully.'));
        } catch (Exception $e) {

            return back()->withNotify(MessageHelper::notify('erorr'));
        }
    }
}
