<?php
// ============================================================
// app/Services/ImageService.php
// ============================================================

namespace App\Services;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageService
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    /**
     * Сохранить изображение со сжатием
     * @param UploadedFile $file
     * @param string $folder — папка в storage/app/public/
     * @param int $maxWidth — максимальная ширина
     * @param int $quality — качество JPEG (0-100)
     */
    public function store(
        UploadedFile $file,
        string $folder,
        int $maxWidth = 1200,
        int $quality = 82
    ): string {
        $filename = Str::uuid() . '.jpg';
        $path = storage_path("app/public/{$folder}/{$filename}");

        // Создаём папку если нет
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $this->manager
            ->read($file->getRealPath())
            ->scaleDown(width: $maxWidth)  // уменьшаем если шире maxWidth, не увеличиваем
            ->toJpeg(quality: $quality)
            ->save($path);

        return "{$folder}/{$filename}";
    }

    /**
     * Удалить файл из storage
     */
    public function delete(?string $path): void
    {
        if ($path) {
            $fullPath = storage_path("app/public/{$path}");
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
    }
}


// ============================================================
// КАК ИСПОЛЬЗОВАТЬ В КОНТРОЛЛЕРАХ
// Замени все вхождения $request->file('cover_image')->store(...)
// на вызов сервиса
// ============================================================

/*

// В начале контроллера добавить:
use App\Services\ImageService;

// В конструктор или метод:
$imageService = new ImageService();

// Вместо:
$data['cover_image'] = $request->file('cover_image')->store('posts', 'public');

// Писать:
$data['cover_image'] = $imageService->store($request->file('cover_image'), 'posts');

// Для обложек новостей (большие, нужно качество):
$data['cover_image'] = $imageService->store($request->file('cover_image'), 'posts', 1200, 82);

// Для фото мест (средние):
$data['cover_image'] = $imageService->store($request->file('cover_image'), 'places', 1000, 80);

// Для фото объявлений (можно поменьше):
$imagePaths[] = $imageService->store($image, 'ads', 800, 78);

// Для OG-изображений (строго 1200px):
$data['og_image'] = $imageService->store($request->file('og_image'), 'seo', 1200, 85);

// Удаление старого файла:
$imageService->delete($post->cover_image);

*/
