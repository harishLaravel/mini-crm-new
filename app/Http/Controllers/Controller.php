<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function singleImageUpload($file, $destinationPath)
    {
        $originalFile = $file->getClientOriginalName();
        $fileName = pathinfo($originalFile, PATHINFO_FILENAME);
        $fileName = str_replace(' ', '-', $fileName);
        $extension = $file->getClientOriginalExtension();
        $newFileName = $fileName . '-' . uniqid() . '.' . $extension;

        $path = $file->storeAs('public/' . $destinationPath, $newFileName);

        $publicPath = str_replace('public/', 'storage/', $path);

        return json_encode($publicPath);
    }
}
