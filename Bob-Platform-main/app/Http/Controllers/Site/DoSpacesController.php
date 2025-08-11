<?php

namespace App\Http\Controllers\Site;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\CdnService;
use App\Http\Requests\Do\DigitalOceanStoreRequest;
use App\Http\Requests\Do\DigitalOceanDeleteRequest;
use App\Http\Requests\Do\DigitalOceanUpdateRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class DoSpacesController extends Controller
{
    private $cdnService;

    public function __construct(CdnService $cdnService)
    {
        $this->cdnService = $cdnService;
    }

    public function store(DigitalOceanStoreRequest $request)
    {
        $file = $request->asFile('doctorProfileImageFile');
        $fileName = (string) Str::uuid();
        $folder = config('filesystems.disks.do.folder');

        Storage::disk('do')->put(
            "{$folder}/{$fileName}",
            file_get_contents($file)
        );

        return response()->json(['message' => 'File uploaded'], 200);
    }

    public function delete(DigitalOceanDeleteRequest $request)
    {
        $fileName = $request->validated()['doctorProfileImageFileName'];
        $folder = config('filesystems.disks.do.folder');

        Storage::disk('do')->delete("{$folder}/{$fileName}");
        $this->cdnService->purge($fileName);

        return response()->json(['message' => 'File deleted'], 200);
    }
    public function update(DigitalOceanUpdateRequest $request)
    {
        $file = $request->asFile('doctorProfileImageFile');
        $fileName = $request->validated()['doctorProfileImageFileName'];
        $folder = config('filesystems.disks.do.folder');

        Storage::disk('do')->put(
            "{$folder}/{$fileName}",
            file_get_contents($file)
        );
        $this->cdnService->purge($fileName);

        return response()->json(['message' => 'File updated'], 200);
    }

    public function serveFile($filename)
    {
        try {
            // Assuming the file is stored under a specific folder in the bucket
            $folder = 'beaches/images'; // Adjust this path as necessary
            $filePath = "{$folder}/{$filename}";
    
            if (!Storage::disk('do')->exists($filePath)) {
                return response()->json(['error' => 'File not found'], 404);
            }
    
            $file = Storage::disk('do')->get($filePath);
            $mimeType = Storage::disk('do')->mimeType($filePath);
    
            return response($file, 200)->header('Content-Type', $mimeType);
        } catch (\Exception $e) {
            Log::error('Error in serveFile: ' . $e->getMessage());
            return response()->json(['error' => 'An error occurred'], 500);
        }
    }
    

}
