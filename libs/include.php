<?php

    // JS LIBS
    function getLibs(...$libNames){
        $baseFolder = dirname($_SERVER["SCRIPT_NAME"]).'/libs';
        $return = "";
        $libLocation = __DIR__; // Use absolute path for better reliability

        foreach ($libNames as $libName) {
            $libPath = $libLocation . '/' . $libName;

            // Ensure the library folder exists
            if (!is_dir($libPath)) {
                continue;
            }

            $files = scandir($libPath);
            foreach ($files as $file) {
                // Skip "." and ".." entries
                if ($file === '.' || $file === '..') {
                    continue;
                }

                $fileExtension = pathinfo($file, PATHINFO_EXTENSION);
                $fullName = str_replace("//","/",$baseFolder.'/' . $libName . '/' . $file . '?t='.time());
                //echo $baseFolder.'/' . $libName . '/' . $file . '?t='.time();
                switch ($fileExtension) {
                    case "js":
                        $return .= '<script src="'.$fullName.'"></script>' . "\n";
                        break;
                    case "css":
                        $return .= '<link rel="stylesheet" href="'.$fullName.'"></script>' . "\n";
                        break;
                }
            }
        }
        echo $return;
    }


?>