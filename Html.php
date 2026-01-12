<?php

require_once 'Helper.php';
class Html
{
    static function head()
    {
        echo <<<HTML
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <link rel="stylesheet" type="text/css" href="matrix.css">
                <title>Mátrix</title>
            </head>
        HTML;
    }

    static function body()
    {
        echo "<body>";

    }

    static function footer()
    {
        echo <<<HTML
                <footer>Kovács Máté(12.P), 2026</footer>
            </body>
            </html>
        HTML;
    }

    private static function tableHead($n)
    {
        echo '
            <table>
                <thead>
                    <tr>';
                    for ($i = 0; $i < $n; $i++) {
                        echo "<th>" . $i + 1 . "</th>";
                }
        echo '
                    </tr>
                </thead>
            <tbody>';
    }

    private static function tableFooter($n)
    {
        echo '</tbody><tfoot><tr>';
        for ($i = 0; $i < $n; $i++) {
            echo "<td>&nbsp;</td>";
        }
        echo '</tr></tfoot></table><br>';
    }

    private static function tableRow($n, $data,$be)
    {
        echo '<tr>';
        for ($i = 0; $i < $n; $i++) {
            $class = self::getClass($data[$i],$be);
            echo "<td $class>{$data[$i]}</td>";
        }
        echo '</tr>';
    }

    static function table($n, $data,$be)
    {
        self::tableHead($n);
        for ($i = 0; $i < $n; $i++) {
            self::tableRow($n, $data[$i],$be);
        }
        self::tableFooter($n);
    }

    private static function getClass(int $number, $be): string
    {
        $txt=' class="';
        if (Helper::isEven($number)) {
            $txt.=' even';
        }
        if (Helper::isPrime($number)) {
            $txt.= ' prime';
        }
        if ($number==Helper::small($be)){
            $txt.= ' legkis';
        }
        if ($number==Helper::big($be)){
            $txt.= ' legnagy';
        }
        if ($number==(int)Helper::gyakorisag($be)[0]){
            $txt.= ' gyakori';
        }
        
        $txt.='"';
        return  $txt;
    }

}
