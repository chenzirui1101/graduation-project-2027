<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Goods;
use App\Models\GoodsImage;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $params = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'page_size' => ['nullable', 'integer', 'min:1', 'max:100'],
            'keyword' => ['nullable', 'string', 'max:120'],
        ]);

        $page = (int) ($params['page'] ?? 1);
        $pageSize = (int) ($params['page_size'] ?? 20);

        $query = Gallery::query();

        if (! empty($params['keyword'])) {
            $query->where('name', 'like', '%'.$params['keyword'].'%');
        }

        $total = (clone $query)->count();

        $items = $query->orderByDesc('id')
            ->forPage($page, $pageSize)
            ->get()
            ->map(fn (Gallery $gallery) => [
                'id' => $gallery->id,
                'name' => $gallery->name,
                'path' => $gallery->path,
                'size' => $gallery->size,
                'mime' => $gallery->mime,
                'created_at' => $gallery->created_at?->format('Y-m-d H:i:s'),
            ])
            ->values();

        return ApiResponse::success([
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'page_size' => $pageSize,
        ]);
    }

    public function upload(Request $request): JsonResponse
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpeg,png,gif,webp', 'max:5120'],
            'name' => ['nullable', 'string', 'max:120'],
        ], [
            'file.required' => '请选择要上传的图片',
            'file.image' => '只能上传图片文件',
            'file.mimes' => '仅支持 jpg、png、gif、webp 格式',
            'file.max' => '图片大小不能超过 5MB',
        ]);

        /** @var User $admin */
        $admin = $request->attributes->get('admin_user');
        $file = $request->file('file');

        $relativeDir = 'uploads/gallery/'.date('Ym');
        $absoluteDir = public_path($relativeDir);
        File::ensureDirectoryExists($absoluteDir);

        $size = $file->getSize() ?: 0;
        $mime = $file->getClientMimeType();
        $originalName = $file->getClientOriginalName();

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $filename = date('dHis').Str::random(12).'.'.$extension;

        $file->move($absoluteDir, $filename);

        $name = $data['name'] ?? pathinfo($originalName, PATHINFO_FILENAME);

        $gallery = Gallery::create([
            'name' => $name !== '' ? $name : '未命名图片',
            'path' => '/'.$relativeDir.'/'.$filename,
            'size' => $size,
            'mime' => $mime,
            'admin_id' => $admin->id,
        ]);

        return ApiResponse::success([
            'id' => $gallery->id,
            'name' => $gallery->name,
            'path' => $gallery->path,
        ], '上传成功');
    }

    public function destroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:galleries,id'],
        ], [
            'ids.required' => '请选择要删除的图片',
        ]);

        $galleries = Gallery::whereIn('id', $data['ids'])->get();

        $usedNames = [];

        foreach ($galleries as $gallery) {
            $used = Goods::withTrashed()->where('image', $gallery->path)->exists()
                || GoodsImage::where('img', $gallery->path)->exists();

            if ($used) {
                $usedNames[] = $gallery->name;
            }
        }

        if ($usedNames) {
            return ApiResponse::fail('以下图片正被商品使用，无法删除：'.implode('、', $usedNames), 2);
        }

        foreach ($galleries as $gallery) {
            $this->deleteFile($gallery->path);
            $gallery->delete();
        }

        return ApiResponse::success(true, '删除成功');
    }

    private function deleteFile(string $path): void
    {
        if (! Str::startsWith($path, '/uploads/gallery/')) {
            return;
        }

        $absolute = public_path(ltrim($path, '/'));

        if (File::exists($absolute)) {
            File::delete($absolute);
        }
    }
}
