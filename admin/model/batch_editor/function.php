<?php
/*
 * @ https://EasyToYou.eu - IonCube v11 Decoder Online
 * @ PHP 7.2 & 7.3
 * @ Decoder version: 1.0.6
 * @ Release: 10/08/2022
 */

// Decoded file for php version 71.
class ModelBatchEditorFunction extends Model
{
    public function getImageDirectories($path = "data/")
    {
        $this->load->model("batch_editor/setting");
        $option = $this->model_batch_editor_setting->get("option");
        if (!$directories) {
            if (VERSION < "2.0.0.0") {
                $directories = ["data/"];
            } else {
                $directories = ["catalog/"];
                if ($path == "data/") {
                    $path = "catalog/";
                }
            }
        }
        $results = scandir($option["dir_image"] . $path);
        foreach ($results as $result) {
            if ($result != "." && $result != ".." && is_dir($option["dir_image"] . $path . $result)) {
                $directories[] = $path . $result . "/";
                $this->getImageDirectories($path . $result . "/");
            }
        }
        return $directories;
    }
    public function translit($string, $space = "_")
    {
        $symbols = ["а" => "a", "б" => "b", "в" => "v", "г" => "g", "д" => "d", "е" => "e", "ё" => "e", "ж" => "zh", "з" => "z", "и" => "i", "й" => "y", "к" => "k", "л" => "l", "м" => "m", "н" => "n", "о" => "o", "п" => "p", "р" => "r", "с" => "s", "т" => "t", "у" => "u", "ф" => "f", "х" => "h", "ц" => "c", "ч" => "ch", "ш" => "sh", "щ" => "sch", "ь" => "", "ы" => "y", "ъ" => "", "э" => "e", "ю" => "yu", "я" => "ya", "А" => "A", "Б" => "B", "В" => "V", "Г" => "G", "Д" => "D", "Е" => "E", "Ё" => "E", "Ж" => "Zh", "З" => "Z", "И" => "I", "Й" => "Y", "К" => "K", "Л" => "L", "М" => "M", "Н" => "N", "О" => "O", "П" => "P", "Р" => "R", "С" => "S", "Т" => "T", "У" => "U", "Ф" => "F", "Х" => "H", "Ц" => "C", "Ч" => "Ch", "Ш" => "Sh", "Щ" => "Sch", "Ь" => "", "Ы" => "Y", "Ъ" => "", "Э" => "E", "Ю" => "Yu", "Я" => "Ya"];
        $string = strip_tags(html_entity_decode($string, ENT_QUOTES, "UTF-8"));
        $string = str_replace(["\n", "\r", "±"], " ", $string);
        $string = preg_replace("/\\s+/", " ", $string);
        $string = strtr($string, $symbols);
        $string = function_exists("mb_strtolower") ? mb_strtolower($string) : strtolower($string);
        $string = preg_replace("~[^a-z0-9]+~u", $space, $string);
        $string = trim($string, $space);
        $string = preg_replace("/\\" . $space . "{2,}/", $space, $string);
        return $string;
    }
}

?>