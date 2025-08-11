<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use App\Models\Beach;
use Illuminate\Http\Request;

class BeachController extends Controller
{
    private $model;

    public function __construct(Beach $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $beaches = $this->model::paginate(getPaginate(20));


        return view('admin.beach.index', compact('beaches'));
    }


    public function edit($id)
    {
        $beach = $this->model::where('id', $id)->first();


        return view('admin.beach.edit', compact('beach'));
    }

    public function update(Request $request, $id)
    {

        try {

            $beach = $this->model::find($id);

            $beach->update([
                'name' => $request->name,
                'address' => $request->address,
                'location' => $request->location,
            ]);

            $beach->commision()->updateOrCreate(
                ['beach_id' => $beach->id],
                ['commission' => $request->commission ?? 0]
            );

            $beach->invoiceInterval()->updateOrCreate(
                ['beach_id' => $beach->id],
                ['interval_days' => $request->interval ?? 0]
            );
        } catch (\Exception $e) {


            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }

        return redirect()->route('admin.beaches.all')->withNotify(MessageHelper::notify('success', 'Beach updated successfully'));
    }

    public function destroy(string $id)
    {  try {

         $this->model::find($id)->delete();
        } catch (\Exception $e) {

            return redirect()->back()->withNotify(MessageHelper::notify('error'));
        }

        return redirect()->back()->withNotify(MessageHelper::notify('success', 'Business deleted successfully'));
    }
}
