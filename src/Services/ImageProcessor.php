<?php

namespace App\Services;

class ImageProcessor
{
    private string $uploadDir;

    public function __construct(string $uploadDir)
    {
        $this->uploadDir = rtrim($uploadDir, '/');

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    /**
     * Обрабатывает изображение с URL:
     * - проверка размеров
     * - ресайз по высоте до 200px
     * - обрезка до квадрата 200x200
     * - добавление текста
     * - сохранение в uploadDir
     *
     * @param string $url       URL исходного изображения
     * @param int $minWidth     Минимальная ширина
     * @param int $minHeight    Минимальная высота
     * @param string|null $text Текст для наложения
     *
     * @return string           Путь к сохранённой картинке (для использования в Twig)
     *
     * @throws \Exception
     */
    public function processFromUrl(string $url, int $minWidth, int $minHeight, ?string $text = null): string
    {
        $imageContent = @file_get_contents($url);
        if ($imageContent === false) {
            throw new \Exception("Не удалось скачать изображение с URL: $url");
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'img_');
        file_put_contents($tmpFile, $imageContent);

        $sizeInfo = getimagesize($tmpFile);
        if ($sizeInfo === false) {
            unlink($tmpFile);
            throw new \Exception("Файл не является изображением");
        }

        [$width, $height, $type] = $sizeInfo;

        if ($width < $minWidth || $height < $minHeight) {
            unlink($tmpFile);
            throw new \Exception("Изображение меньше минимальных размеров ({$minWidth}x{$minHeight})");
        }

        switch ($type) {
            case IMAGETYPE_JPEG:
                $srcImage = imagecreatefromjpeg($tmpFile);
                break;
            case IMAGETYPE_PNG:
                $srcImage = imagecreatefrompng($tmpFile);
                break;
            default:
                unlink($tmpFile);
                throw new \Exception("Неподдерживаемый формат изображения");
        }

        $targetSize = 200;

        $ratio = $targetSize / $height;
        $newWidth = (int)($width * $ratio);
        $resized = imagecreatetruecolor($newWidth, $targetSize);
        imagecopyresampled($resized, $srcImage, 0, 0, 0, 0, $newWidth, $targetSize, $width, $height);

        $finalImage = imagecreatetruecolor($targetSize, $targetSize);
        $srcX = max(0, (int)(($newWidth - $targetSize) / 2));
        imagecopy($finalImage, $resized, 0, 0, $srcX, 0, $targetSize, $targetSize);

        if ($text) {
            $color = imagecolorallocate($finalImage, 0, 0, 0); // чёрный
            $fontSize = 5;
            $x = 50;
            $y = 50;
            imagestring($finalImage, $fontSize, $x, $y, $text, $color);
        }

        $filename = uniqid('img_') . '.jpg';
        $outputPath = $this->uploadDir . '/' . $filename;
        imagejpeg($finalImage, $outputPath, 90);

        imagedestroy($srcImage);
        imagedestroy($resized);
        imagedestroy($finalImage);
        unlink($tmpFile);

        return '/uploads/' . $filename; // путь для использования в Twig / JSON
    }
}
