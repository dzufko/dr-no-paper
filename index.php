<?php
    require_once("__globals.php");
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
    <?php
        getLibs("jquery","bootstrap");
    ?>
    <style>
        
        

        @media (max-width:800px){
            #error{
                display:block;
            }
            #app{
                display:none;
            }

        }
        @media (min-width:800px){
            #error{
                display:none;
            }
            #app{
                display:hidden;
            }
        }

        #app{
            display:block;
        }

        #editor{
            padding:10px;
            overflow:scroll;
        }

        .page{
            box-shadow: 1px 0px 10px 0px;
            width:90%;
            aspect-ratio: 1 / 1.1414;
            margin-bottom:10px;
        }

    </style>
</head>
<body>
    <div id="error">Screen is too small.</div>
    <div id="app" class="w-100">
        <div class="row">
            <div class="col-3 p-0 m-0">
                <div class="row">
                    <div class="col-12 vh-100  p-0 m-0" style="overflow:scroll;">
                        <h1>Select PDF</h1>
                        <input type="file">
                        <button class="btn btn-primary">Process</button>    
                        <hr>
                    </div>
                </div>
            </div>
            <div class="col-9  p-0 m-0">
                <div id="editor" class="vh-100 w-100 py-5">
                    <div class="page">
                        as
                    </div>
                    <div class="page">
                        as
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>