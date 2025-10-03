<?php
/*
 * PHP QR Code encoder
 *
 * Image output of code using GD2
 *
 * PHP QR Code is distributed under LGPL 3
 * Copyright (C) 2010 Dominik Dzienia <deltalab at poczta dot fm>
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 3 of the License, or any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA
 */
 define('QR_IMAGE', true);

class QRimage {
    public static $black = array(255,255,255);
    public static $white = array(0,0,0);

    public static function png($frame, $imgW, $imgH, $filename = false, $pixelPerPoint = 4, $outerFrame = 4, $saveandprint = false) 
    {
        // Memanggil fungsi bawaan PHP untuk membuat gambar
        

        // Lakukan operasi lain dengan gambar...

        if ($filename === false) {
            header("Content-type: image/png");
            imagepng($image);
        } else {
            if ($saveandprint === true) {
                imagepng($image, $filename);
                header("Content-type: image/png");
                imagepng($image);
            } else {
                
            }
        }

        
    }

    public static function generateJPEG($frame, $filename = false, $pixelPerPoint = 8, $outerFrame = 4, $quality = 85) 
    {
        $image = self::createImage($frame, $pixelPerPoint, $outerFrame);

        if ($filename === false) {
            header("Content-type: image/jpeg");
            imagejpeg($image, null, $quality);
        } else {
            imagejpeg($image, $filename, $quality);            
        }

        imagedestroy($image);
    }

    private static function createImage($frame, $pixelPerPoint = 4, $outerFrame = 4) 
    {
        $h = count($frame);
        $w = strlen($frame[0]);

        $imgW = $w + 2 * $outerFrame;
        $imgH = $h + 2 * $outerFrame;

        $base_image = imagecreate($imgW, $imgH);

        // Buat warna hitam dan putih
        $black = imagecolorallocate($base_image, 0, 0, 0);
        $white = imagecolorallocate($base_image, 255, 255, 255);

        imagefill($base_image, 0, 0, $black);

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                if ($frame[$y][$x] == '1') {
                    imagesetpixel($base_image, $x + $outerFrame, $y + $outerFrame, $white); 
                }
            }
        }

        // Perbesar gambar sesuai dengan piksel per titik yang ditentukan
        $target_image = imagecreatetruecolor($imgW * $pixelPerPoint, $imgH * $pixelPerPoint);
        imagecopyresized($target_image, $base_image, 0, 0, 0, 0, $imgW * $pixelPerPoint, $imgH * $pixelPerPoint, $imgW, $imgH);
        imagedestroy($base_image);

        return $target_image;
    }
}

