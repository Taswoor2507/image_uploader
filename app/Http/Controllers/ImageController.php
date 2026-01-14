<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View as IlluminateView;


class ImageController extends Controller
{
    protected ImageUploadService $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    public function index():IlluminateView{
            $images = Image::latest()->paginate(12);
            return view('index' , compact('images'));
    }

    // hanlde image upload 

   public function store(Request $request):RedirectResponse{
        $request->validate([
            'image'=> 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

     try {
        $keepLocalCopy = $request->boolean('keep_local_copy', false);
        $image = $this->imageUploadService->uploadImage(
            $request->file('image'),
            $keepLocalCopy
        );
        return redirect()->route('images.index')
        ->with("success" , "Image uploaded succesfully to cloudinry ");

     } catch (\Throwable $th) {
        return redirect()->route('images.index')
        ->with("error" ,  'UPload failed' . $th->getMessage());
     }
   }
}
