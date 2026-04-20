<?php
class Normalizer
{
    public static function normalize($str)
    {
        $str = strtolower($str);
        $str = iconv('UTF-8', 'ASCII//TRANSLIT', $str);

        return preg_replace('/[^a-z ]/', '', $str);
    }
}
