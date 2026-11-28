<?php

namespace App\Http\Controllers;

use App\Models\Grandmaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GrandmasterController extends Controller
{
    public function index()
    {
        $grandmasters = Grandmaster::orderBy('id')->get();
        return view('grandmasters.index', compact('grandmasters'));
    }

    public function create()
    {
        return view('grandmasters.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateGrandmaster($request);

        if ($request->hasFile('image')) {
            $data['image'] = $this->saveImage($request->file('image'));
        }

        Grandmaster::create($data);

        return redirect()->route('grandmasters.index')->with('success', 'Гроссмейстер добавлен.');
    }

    public function show(Grandmaster $grandmaster)
    {
        return view('grandmasters.show', compact('grandmaster'));
    }

    public function edit(Grandmaster $grandmaster)
    {
        return view('grandmasters.edit', compact('grandmaster'));
    }

    public function update(Request $request, Grandmaster $grandmaster)
    {
        $data = $this->validateGrandmaster($request);

        if ($request->hasFile('image')) {
            if ($grandmaster->image) {
                Storage::disk('public')->delete($grandmaster->image);
            }
            $data['image'] = $this->saveImage($request->file('image'));
        }

        $grandmaster->update($data);

        return redirect()->route('grandmasters.index')->with('success', 'Данные обновлены.');
    }

    public function destroy(Grandmaster $grandmaster)
    {
        $grandmaster->delete();
        return redirect()->route('grandmasters.index')->with('success', 'Гроссмейстер удалён.');
    }

    private function validateGrandmaster(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date'],
            'max_rating' => ['required', 'integer', 'min:0', 'max:4000'],
            'tournament' => ['required', 'string', 'max:255'],
            'result' => ['required', 'numeric', 'min:0', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function saveImage($file): string
    {
        $directory = storage_path('app/public/grandmasters');
        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $filename = uniqid('grandmaster_', true) . '.' . $extension;
        $destination = $directory . DIRECTORY_SEPARATOR . $filename;

        [$width, $height, $type] = getimagesize($file->getRealPath());

        $source = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => imagecreatefromwebp($file->getRealPath()),
            default => null,
        };

        if (!$source) {
            $file->storeAs('grandmasters', $filename, 'public');
            return 'grandmasters/' . $filename;
        }

        $targetWidth = 900;
        $targetHeight = 650;
        $sourceRatio = $width / $height;
        $targetRatio = $targetWidth / $targetHeight;

        if ($sourceRatio > $targetRatio) {
            $cropHeight = $height;
            $cropWidth = (int) round($height * $targetRatio);
            $srcX = (int) round(($width - $cropWidth) / 2);
            $srcY = 0;
        } else {
            $cropWidth = $width;
            $cropHeight = (int) round($width / $targetRatio);
            $srcX = 0;
            $srcY = (int) round(($height - $cropHeight) / 2);
        }

        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($type === IMAGETYPE_PNG) {
            imagealphablending($target, false);
            imagesavealpha($target, true);
        }

        imagecopyresampled($target, $source, 0, 0, $srcX, $srcY, $targetWidth, $targetHeight, $cropWidth, $cropHeight);

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($target, $destination, 88),
            IMAGETYPE_PNG => imagepng($target, $destination),
            IMAGETYPE_WEBP => imagewebp($target, $destination, 88),
        };

        imagedestroy($source);
        imagedestroy($target);

        return 'grandmasters/' . $filename;
    }
}
