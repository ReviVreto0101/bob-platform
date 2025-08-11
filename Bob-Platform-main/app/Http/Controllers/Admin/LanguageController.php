<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\MessageHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Language;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class LanguageController extends Controller
{

    private $model;

    public function __construct(Language $model)
    {
        $this->model = $model;
    }

    public function langManage($lang = false)
    {

        $languages = $this->model::orderBy('is_default', 'desc')->get();
        return view('admin.languages.index', compact('languages'));
    }

    public function langStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:40',
            'code' => 'required|string|max:40|unique:languages'
        ]);

        $data = file_get_contents(resource_path('lang/') . 'en.json');
        $json_file = strtolower($request->code) . '.json';
        $path = resource_path('lang/') . $json_file;

        File::put($path, $data);


        $language = new  Language();

        if ($request->is_default) {
            $lang = $language->where('is_default', 1)->first();
            if ($lang) {
                $lang->is_default = 0;
                $lang->save();
            }
        }
        $language->name = $request->name;
        $language->status = $request->status;
        $language->code = strtolower($request->code);
        $language->is_default = $request->is_default ? 1 : 0;
        $language->save();
        return back()->withNotify(MessageHelper::notify('success', 'Language has been added successfully.'));
    }

    public function langUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $language =  $this->model::findOrFail($id);

        if (!$request->is_default) {
            $defaultLang = Language::where('is_default', 1)->where('id', '!=', $id)->exists();
            if (!$defaultLang) {
                return back()->withNotify(MessageHelper::notify('error', 'You\'ve to set another language as default before unset this.'));
            }
        }

        if (!$request->status) {
            $activeLanguagesCount =  $this->model::where('status', 1)->count();

            if ($language->status && $activeLanguagesCount <= 1) {
                return back()->withNotify(MessageHelper::notify('error', 'At least one language must remain active.'));
            }
        }
        $language->status = $request->status;
        $language->name = $request->name;
        $language->code = $request->code;
        $language->is_default = $request->is_default ? 1 : 0;
        $language->save();

        if ($request->is_default) {
            $lang =  $this->model::where('is_default', 1)->where('id', '!=', $language->id)->first();
            if ($lang) {
                $lang->is_default = 0;
                $lang->save();
            }
        }


        return back()->withNotify(MessageHelper::notify('success', 'The language update successfully.'));
    }

    public function langDelete($id)
    {
        $lang =  $this->model::find($id);
        fileManager()->removeFile(resource_path('lang/') . $lang->code . '.json');
        $lang->delete();

        return back()->withNotify(MessageHelper::notify('success', 'Language has been deleted successfully.'));
    }

    public function langEdit($id)
    {
        $lang =  $this->model::find($id);
        $pageTitle = "Update " . $lang->name . " Keywords";
        $list_lang =  $this->model::all();
        $jsonFilePath = resource_path('lang/') . $lang->code . '.json';

        if (!file_exists($jsonFilePath)) {


            return back()->withNotify(MessageHelper::notify('error', 'File not found'));
        }

        $json = file_get_contents($jsonFilePath);
        $decodedJson = json_decode($json, true);

        if ($decodedJson === null) {

            return back()->withNotify(MessageHelper::notify('error', 'Invalid JSON file'));
        }

        $searchKeyword = request()->get('keyword');
        $filteredKeys = [];

        if ($searchKeyword) {
            foreach (array_keys($decodedJson) as $key) {
                if (is_string($key) && stripos($key, $searchKeyword) !== false) {

                    $filteredKeys[$key] = $decodedJson[$key];
                }
            }
        } else {
            $filteredKeys = $decodedJson;
        }

        $collection = collect($filteredKeys);

        $perPage = 10;
        $currentPage = request()->get('page') ?: 1;
        $paginatedData = $collection->slice(($currentPage - 1) * $perPage, $perPage)->all();

        $paginatedJson = new LengthAwarePaginator(
            $paginatedData,
            count($collection),
            $perPage,
            $currentPage,
            ['path' => url()->current()]
        );

        return view('admin.languages.edit', compact('pageTitle', 'paginatedJson', 'lang', 'list_lang'));
    }


    public function storeLanguageJson(Request $request, $id)
    {
        $lang =  $this->model::find($id);
        $this->validate($request, [
            'key' => 'required',
            'value' => 'required'
        ]);

        $items = file_get_contents(resource_path('lang/') . $lang->code . '.json');
        $reqKey = trim($request->key);

        if (array_key_exists($reqKey, json_decode($items, true))) {
            return back()->withNotify(MessageHelper::notify('error', 'Key already exists.'));
        } else {
            $newArr[$reqKey] = trim($request->value);
            $itemData = json_decode($items, true);
            $result = array_merge($itemData, $newArr);


            file_put_contents(resource_path('lang/') . $lang->code . '.json', json_encode($result));


            if ($lang->is_default) {
                $otherLanguages =  $this->model::where('id', '!=', $id)->get();

                foreach ($otherLanguages as $otherLang) {
                    $otherItems = file_get_contents(resource_path('lang/') . $otherLang->code . '.json');
                    $otherItemData = json_decode($otherItems, true);


                    if (!isset($otherItemData[$reqKey])) {
                        $otherItemData[$reqKey] = '';
                        file_put_contents(resource_path('lang/') . $otherLang->code . '.json', json_encode($otherItemData));
                    }
                }
            } else {
                $langItems = file_get_contents(resource_path('lang/') . $lang->code . '.json');
                $langItemData = json_decode($langItems, true);


                if (!isset($langItemData[$reqKey])) {
                    $langItemData[$reqKey] = null;
                    file_put_contents(resource_path('lang/') . $lang->code . '.json', json_encode($langItemData));
                }
            }

            return back()->withNotify(MessageHelper::notify('success', 'Language key has been added successfully.'));
        }
    }


    public function deleteLanguageJson(Request $request, $id)
    {

        $this->validate($request, [
            'key' => 'required',

        ]);

        $key = $request->key;
        $lang =  $this->model::find($id);
        $data = file_get_contents(resource_path('lang/') . $lang->code . '.json');

        $json_arr = json_decode($data, true);
        unset($json_arr[$key]);

        file_put_contents(resource_path('lang/') . $lang->code . '.json', json_encode($json_arr));


        return back()->withNotify(MessageHelper::notify('success', 'Language key has been deleted successfully.'));
    }

    public function updateLanguageJson(Request $request, $id)
    {
        $this->validate($request, [
            'key' => 'required',
            'value' => 'required'
        ]);

        $key = trim($request->key);
        $reqValue = $request->value;
        $lang =  $this->model::find($id);

        $data = file_get_contents(resource_path('lang/') . $lang->code . '.json');

        $json_arr = json_decode($data, true);

        $json_arr[$key] = $reqValue;

        file_put_contents(resource_path('lang/') . $lang->code . '.json', json_encode($json_arr));

        return back()->withNotify(MessageHelper::notify('success', 'Language key has been updated successfully.'));
    }


    public function exportKeywords($id)
    {
        $lang =  $this->model::find($id);

        $data = file_get_contents(resource_path('lang/') . $lang->code . '.json');

        if ($data !== false) {
            $filename = 'exported_' . $lang->code . '_keywords.json';

            $headers = [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            return Response::make($data, 200, $headers);
        } else {
            return back()->withNotify(MessageHelper::notify('error', 'Failed to export language keywords.'));
        }
    }
}
