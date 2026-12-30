<?php

if ('taufik-nurrohman.com' !== ($_SERVER['HTTP_HOST'] ?? 0) && !in_array($_SERVER['REMOTE_ADDR'] ?? 0, ['127.0.0.1', '::1'], true)) {
    exit;
}

error_reporting(E_ALL);

ini_set('display_errors', true);
ini_set('display_startup_errors', true);
ini_set('html_errors', 1);

define('D', DIRECTORY_SEPARATOR);
define('PATH', __DIR__);

require PATH . D . '..' . D . '..' . D . 'from.php';

if (is_array($_GET['block'] ?? 0)) {
    header('location: from.php');
    exit;
}

if (is_array($_GET['line'] ?? 0)) {
    header('location: from.php');
    exit;
}

if (is_array($_GET['test'] ?? 0)) {
    header('location: from.php');
    exit;
}

if (is_array($_GET['view'] ?? 0)) {
    header('location: from.php');
    exit;
}

if (is_array($_GET['batch'] ?? 0)) {
    header('location: from.php');
    exit;
}

$block = !!basename($_GET['block'] ?? '1');
$line = strtoupper(basename($_GET['line'] ?? 'LF'));
$test = basename($_GET['test'] ?? 'p');
$view = basename($_GET['view'] ?? 'source');

$batch = basename($_GET['batch'] ??  glob(PATH . D . 'from' . D . $test . D . '*', GLOB_ONLYDIR)[0] ?? '*');

// <https://github.com/mecha-cms/mecha/blob/v3.2.0/engine/f.php#L20-L35>
if (!function_exists('array_is_list')) {
    // PHP < 8.1
    function array_is_list(array $array): bool {
        if (!$array) {
            return true;
        }
        $key = -1;
        foreach ($array as $k => $v) {
            if ($k !== ++$key) {
                return false;
            }
        }
        return true;
    }
}

function view(string $text) {
    $i = 0;
    $limit = strlen($text);
    $s = "";
    while ($i < $limit) {
        $c = $text[$i];
        if ("\n" === $c) {
            $s .= '<mark class="c c-n">' . $c . '</mark>';
            ++$i;
            continue;
        }
        if ("\r" === $c) {
            $s .= '<mark class="c c-r">' . ("\n" === ($text[$i + 1] ?? "") ? "" : $c) . '</mark>';
            ++$i;
            continue;
        }
        if ("\t" === $c) {
            $s .= '<mark class="c c-t">' . $c . '</mark>';
            ++$i;
            continue;
        }
        if (' ' === $c) {
            for ($w = $i; $w < $limit && ' ' === $text[$w]; ++$w);
            if (
                // More than one space in a row
                ($w - $i) > 1 ||
                // Space at the start of the line
                ($w === $limit || "\n" === $text[$w] || "\r" === $text[$w]) ||
                // Space at the end of the line
                (0 === $i || "\n" === $text[$i - 1] || "\r" === $text[$i - 1]) ||
                // Space after a tab character
                ($i > 0 && "\t" === $text[$i - 1]) ||
                // Space before a tab character
                ($w < $limit && "\t" === $text[$w])
            ) {
                $s .= str_repeat('<mark class="c c-s"> </mark>', $w - $i);
            } else {
                $s .= ' ';
            }
            $i = $w;
            continue;
        }
        if ('&' === $c || '<' === $c || '>' === $c) {
            $s .= htmlspecialchars($c);
            ++$i;
            continue;
        }
        $s .= $c;
        ++$i;
    }
    return $s;
}

function view_result(string $text) {
    $b1 = 'blockquote, dd, div, dt, figure, h1, h2, h3, h4, h5, h6, hgroup, hr, p, pre, table';
    $b2 = $b1 . ', dl, ol, ul';
    $s = '<!DOCTYPE html>';
    $s .= '<html dir="ltr">';
    $s .= '<head>';
    $s .= '<meta content="width=device-width" name="viewport">';
    $s .= '<title>Test</title>';
    $s .= '<style>';
    $s .= <<<CSS
* {
  background: 0 0;
  border: 0;
  box-sizing: border-box;
  color: inherit;
  font: inherit;
  margin: 0;
  padding: 0;
  text-decoration: none;
}
a {
  color: #00f;
}
a:focus {
  color: #f00;
}
abbr {
  border-bottom: 1px dotted #000;
  cursor: help;
}
b, legend, strong, th {
  font-weight: bold;
}
blockquote {
  border-left: 4px solid #eee;
  color: #666;
  padding: 0 0 0 0.75em;
}
code, textarea {
  font: normal normal 0.85em/1.25 monospace;
}
code {
  background: #eee;
  display: inline-block;
  padding: 0 0.15em;
  white-space: pre;
}
del {
  text-decoration: line-through;
}
details:open > summary {
  margin-bottom: 1rem;
}
dd, dl {
  margin-left: 1em;
}
ol, ul {
  margin-left: 2em;
}
em, i {
  font-style: italic;
}
fieldset {
  border: 1px solid #000;
  padding: 1em;
}
caption,
figcaption {
  caption-side: bottom;
  color: #666;
  font-size: 0.85em;
  margin-top: 0.5em;
}
figure {
  text-align: center;
}
figure img {
  display: block;
  margin: 0 auto;
}
/* <https://www.modularscale.com/?16&px&1.25> */
dt, h1, h2, h3, h4, h5, h6 {
  line-height: 1.25;
}
h1 {
  font-size: 3.815em;
}
h2 {
  font-size: 3.052em;
}
h3 {
  font-size: 2.441em;
}
h4 {
  font-size: 1.953em;
}
h5 {
  font-size: 1.563em;
}
dt, h6 {
  font-size: 1.25em;
}
hr {
  border-top: 1px solid #000;
}
ol {
  list-style-type: decimal;
}
ol[type='A' s] {
  list-style-type: upper-alpha;
}
ol[type='I' s] {
  list-style-type: upper-roman;
}
ol[type='a' s] {
  list-style-type: lower-alpha;
}
ol[type='i' s] {
  list-style-type: lower-roman;
}
ul {
  list-style-type: disc;
}
textarea {
  border: 1px solid #000;
  padding: 0.25em 0.5em;
}
:root {
  background: #fff;
  color: #000;
  font: normal normal 16px/1.5 serif;
  padding: 1em;
}
:target {
  background: #0f0;
}
:where({$b2}) + :where({$b2}) {
  margin-top: 1rem;
}
:where(dt, h1, h2, h3, h4, h5, h6), li::marker {
  color: #900;
}
:where(small, sub, sup) {
  font-size: 0.75em;
}
li:where(:not(:first-child)) > :where({$b1}):where(:first-child) {
  margin-top: 1rem;
}
p img {
  display: inline-block;
  position: relative;
  top: 0.25rem;
}
pre {
  overflow: auto;
  tab-size: 4;
}
pre code {
  background: #000;
  color: #fff;
  display: block;
  overflow: auto;
  padding: 0.5em;
}
table {
  border-collapse: collapse;
  table-layout: fixed;
  width: 100%;
}
td, th {
  border: 1px solid #000;
  padding: 0.5em 0.75em;
  text-align: left;
  vertical-align: top;
}
[role='doc-endnotes'] {
  font-size: 0.85em;
}
CSS;
    $s .= '</style>';
    $s .= '</head>';
    $s .= '<body>';
    $s .= strtr($text, [
        '="1.svg"' => '="../../1.svg"',
        '="2.svg"' => '="../../2.svg"'
    ]);
    $s .= '<script>';
    $s .= <<<JS
const links = document.querySelectorAll('[href^="#"]');
links && links.length && links.forEach(link => {
    link.addEventListener('click', function (e) {
        let target = document.getElementById(this.hash.slice(1));
        if (target) {
            location.hash = this.hash;
            target.scrollIntoView();
        }
        e.preventDefault();
    });
});
JS;
    $s .= '</script>';
    $s .= '</body>';
    $s .= '</html>';
    return $s;
}

function view_source(string $text) {
    $i = 0;
    $limit = strlen($text);
    $s = "";
    while ($i < $limit) {
        $c = $text[$i];
        if ('&' === $c && false !== ($n = strpos($text, ';', $i + 2))) {
            $s .= '<span style="color:#d00;font-weight:bold;">';
            $s .= htmlspecialchars(substr($text, $i, $n += 1 - $i));
            $s .= '</span>';
            $i += $n;
            continue;
        }
        if ('<' === $c) {
            if (0 === substr_compare($text, '<!--', $i, 4) && false !== ($n = strpos($text, '-->', $i))) {
                $s .= '<span style="color:#f80;">';
                $s .= htmlspecialchars(substr($text, $i, $n += 3 - $i));
                $s .= '</span>';
                $i += $n;
                continue;
            }
            if (0 === substr_compare($text, '<![CDATA[', $i, 9) && false !== ($n = strpos($text, ']]>', $i + 9))) {
                $s .= '<span style="color:#f80;">';
                $s .= htmlspecialchars(substr($text, $i, $n += 3 - $i));
                $s .= '</span>';
                $i += $n;
                continue;
            }
            if (0 === substr_compare($text, '<?', $i, 2) && false !== ($n = strpos($text, '?>', $i + 2))) {
                $s .= '<span style="color:#f80;">';
                $s .= htmlspecialchars(substr($text, $i, $n += 2 - $i));
                $s .= '</span>';
                $i += $n;
                continue;
            }
            if (0 === substr_compare($text, '<!', $i, 2) && false !== ($n = strpos($text, '>', $i + 2))) {
                $s .= '<span style="color:#f80;">';
                $s .= htmlspecialchars(substr($text, $i, $n += 1 - $i));
                $s .= '</span>';
                $i += $n;
                continue;
            }
            $q = "";
            for ($n = $i + 1; $n < $limit; ++$n) {
                $c = $text[$n];
                if ($q) {
                    if ($c === $q) {
                        $q = "";
                    }
                    continue;
                }
                if ($c === '"' || $c === "'") {
                    $q = $c;
                    continue;
                }
                if ('>' === $c) {
                    break;
                }
            }
            if ("" === $q && $n < $limit) {
                $s .= '<span style="color:#00b;font-weight:bold;">';
                $part = substr($text, $i, $n += 1 - $i);
                $s .= '&lt;';
                $s .= substr(view_source("\x1a" . substr($part, 1, -1) . "\x1a"), 1, -1);
                $s .= '&gt;';
                $s .= '</span>';
                $i += $n;
                continue;
            }
            $s .= '&lt;';
            ++$i;
            continue;
        }
        if ("\\" === $c) {
            $s .= '<span style="color:#d00;font-weight:bold;">' . $c . '</span>';
            $i += 1;
            continue;
        }
        if ("\t" === $c) {
            $s .= '<span class="c c-t">' . $c . '</span>';
            $i += 1;
            continue;
        }
        $s .= substr($text, $i, $n = strcspn($text, "&<\\\t", $i));
        $i += $n;
    }
    return $s;
}

function view_tree(string $text) {
    $s = "";
    foreach (token_get_all($text) as $t) {
        if (is_array($t)) {
            $color = '00b';
            switch ($t[0]) {
                case T_OPEN_TAG:
                    // $color = 'f70';
                    $color = '00b';
                    break;
                case T_INLINE_HTML:
                    $color = '000';
                    break;
                case T_DOUBLE_ARROW:
                case T_END_HEREDOC:
                case T_RETURN:
                case T_START_HEREDOC:
                    $color = '070';
                    break;
                case T_CONSTANT_ENCAPSED_STRING:
                case T_ENCAPSED_AND_WHITESPACE:
                    $color = 'd00';
                    break;
            }
            $s .= '<span style="color:#' . $color . ';">' . strtr(htmlspecialchars($t[1]), [
                "\t" => "<span class=\"c c-t\">\t</span>",
            ]) . '</span>';
            continue;
        }
        $s .= '<span style="color:#070;">' . strtr(htmlspecialchars($t), [
            "\t" => "<span class=\"c c-t\">\t</span>",
        ]) . '</span>';
    }
    return $s;
}

// <https://github.com/mecha-cms/mecha/blob/v3.2.0/engine/f.php#L1606-L1671>
function export($value, $dent = "", $r = "\n", $key_as_string = false, $is_object = null) {
    if (is_object($value)) {
        if ($value instanceof stdClass) {
            return '(object) ' . export((array) $value, $dent, $r, true, true);
        }
        return '(object) []';
    }
    if (is_array($value)) {
        $values = [];
        if (!$is_object && array_is_list($value)) {
            foreach ($value as $k => $v) {
                $values[] = export($v, $dent . '  ', $r, $key_as_string);
            }
        } else {
            foreach ($value as $k => $v) {
                $k = export($k);
                if ($key_as_string && is_numeric($k)) {
                    $k = "'" . $k . "'";
                }
                $values[] = $k . ' => ' . export($v, $dent . '  ', $r, $key_as_string);
            }
        }
        if (!$values) {
            return '[]';
        }
        return '[' . $r . '  ' . $dent . implode(',' . $r . $dent . '  ', $values) . $r . $dent . ']';
    }
    $value = var_export($value, true);
    if ("''" === $value) {
        return '""';
    }
    if ('NULL' === $value) {
        return 'null';
    }
    if (false !== strpos($value, $r) || false !== strpos(substr($value, 1, -1), "'")) {
        $value = '<<<TEXT' . $r . implode($r, array_map(function ($v) use ($dent) {
            if ("" !== $v) {
                return $dent . strtr($v, ["\\'" => "'"]);
            }
            return "";
        }, explode($r, substr($value, 1, -1)))) . $r . $dent . 'TEXT';
    }
    return $value;
}

if ('LICENSE' === $test) {
    $files = [PATH . D . '..' . D . '..' . D . 'LICENSE'];
} else if ('README' === $test) {
    $files = [PATH . D . '..' . D . '..' . D . 'README.md'];
} else {
    $files = glob(PATH . D . 'from' . D . $test . D . $batch . D . '*.md', GLOB_NOSORT);
}

usort($files, function ($a, $b) {
    $a = strtr(substr($a, 0, -3), ['/' => '-', "\\" => '-']);
    $b = strtr(substr($b, 0, -3), ['/' => '-', "\\" => '-']);
    return strnatcmp($a, $b);
});

$s  = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<meta charset="utf-8">';
$s .= '<title>';
$s .= 'Markdown to HTML';
$s .= '</title>';
$s .= '<style>';
$s .= trim(
<<<CSS
*{background:0 0;border:0;box-sizing:border-box;color:inherit;font:inherit;margin:0;padding:0;text-decoration:none}a{color:#00f}a:focus{color:red}b,h1,h2,h3,h4,h5,h6,legend,strong,th{font-weight:700}button,input,select,textarea{appearance:none;background:50% 50% no-repeat #fff;border:1px solid #000;display:inline-block;height:calc(1.5em + (.125em * 2) + 2px);line-height:1.5em;padding:.125em .5em}button,select{background-color:#eee;cursor:pointer}input[type=checkbox],input[type=radio]{cursor:pointer;height:1em;padding:0;position:relative;width:1em}input[type=radio]{border-radius:100%}input[type=checkbox]:checked::before{border-bottom:1px solid #00f;border-right:1px solid #00f;bottom:3px;content:"";left:3px;position:absolute;right:3px;top:0;transform:rotate(45deg)}input[type=radio]:checked::before{background:#00f;border-radius:100%;bottom:2px;content:"";left:2px;position:absolute;right:2px;top:2px}code,textarea{font:12px/1.25 'Courier New',monospace}textarea{resize:vertical}em,i{font-style:italic}fieldset{border:1px solid #000;padding:1em}fieldset+fieldset{margin-top:1em}hr{border-top:1px solid #000}label{cursor:pointer}legend{line-height:0;padding:0 .25em;white-space:nowrap}pre{overflow:auto;tab-size:4}pre[aria-errormessage]{background:#fcc}pre code{display:block}select{background-image:url(data:image/svg+xml;base64,PHN2ZyB2aWV3Qm94PSIwIDAgMjAgMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTQgN0wxMCAxM0wxNiA3IiBmaWxsPSJub25lIiBzdHJva2U9IiMwMDAiIHN0cm9rZS1saW5lY2FwPSJidXR0IiBzdHJva2UtbGluZWpvaW49Im1pdGVyIiBzdHJva2Utd2lkdGg9IjIiLz48L3N2Zz4=);background-position:right .4em center;background-size:1rem;padding-right:1.75em}.c{font-style:normal;font-weight:400;position:relative}.c::before{background:#dda;bottom:0;color:#774;content:"";text-align:center}.c-n::before{content:'\\5c n'}.c-r::before{content:'\\5c r'}.c-s::before{bottom:0;content:'\\22c5';left:0;position:absolute;right:0;top:0}.c-t::before{bottom:0;left:0;overflow:hidden;position:absolute;right:0;text-align:left;top:0}pre:focus .c-t::before,pre:hover .c-t::before{content:'1234'}:disabled{cursor:not-allowed;opacity:.5}:root{background:#fff;color:#000;font:13px/1.5 Verdana,sans-serif;padding:1em}[role=group]{align-items:center;display:flex;flex-wrap:wrap;gap:.5em}body>form{margin-bottom:1em}body>form>fieldset>p+p,body>main>div+div{margin-top:1em}body>main>div{display:flex;flex-direction:column;gap:1em}body>main>div>iframe,body>main>div>pre{border:1px solid #000;min-width:0;word-wrap:break-word}body>main>div>iframe{border-width:2px;padding:0}body>main>div>p{font-size:75%;margin-top:-.5rem;min-width:0}body>main>div>pre{background:#ffc;padding:.25em .45em;white-space:pre-wrap}@media (min-width:1200px){body>main>div{flex-direction:row}body>main>div>*{flex:1}}
CSS
);
$s .= '</style>';
$s .= '</head>';
$s .= '<body spellcheck="false">';

$s .= '<form action="#top" method="get">';
$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'Navigation';
$s .= '</legend>';
$s .= '<p>';
$s .= '<span role="group" style="gap: 0.75em;">';
$s .= '<b>Block Mode:</b>';
foreach (['Yes' => true, 'No' => false] as $k => $v) {
    $s .= ' ';
    $s .= '<label role="group">';
    $s .= '<input' . ($v === $block ? ' checked' : "") . ' name="block" type="radio" value="' . ((int) $v) . '">';
    $s .= ' ';
    $s .= '<span>';
    $s .= $k;
    $s .= '</span>';
    $s .= '</label>';
}
$s .= '</span>';
$s .= ' ';
$s .= '<span role="group" style="gap: 0.75em;">';
$s .= '<b>Line Ending Preference:</b>';
foreach (['CR', 'LF', 'CRLF'] as $v) {
    $s .= ' ';
    $s .= '<label role="group">';
    $s .= '<input' . ($v === $line ? ' checked' : "") . ' name="line" type="radio" value="' . $v . '">';
    $s .= ' ';
    $s .= '<span>';
    $s .= $v;
    $s .= '</span>';
    $s .= '</label>';
}
$s .= '</span>';
$s .= '</p>';
$s .= '<p role="group">';
foreach (array_merge(glob(PATH . D . 'from' . D . '*', GLOB_ONLYDIR), ['LICENSE', 'README']) as $v) {
    $s .= '<button' . ($test === ($v = basename($v)) ? ' disabled' : "") . ' name="test" type="submit" value="' . htmlspecialchars($v) . '">' . htmlspecialchars($v) . '</button> ';
}
$s  = substr($s, 0, -1) . '</p>';
$s .= '<p role="group">';
$s .= '<select name="view">';
foreach (['result', 'source', 'tree'] as $v) {
    $s .= '<option' . ($v === $view ? ' selected' : "") . ' value="' . htmlspecialchars($v) . '">';
    $s .= ucfirst($v);
    $s .= '</option>';
}
$s .= '</select>';
$s .= ' ';
$s .= '<button name="test" type="submit" value="' . htmlspecialchars($test) . '">';
$s .= 'View';
$s .= '</button>';
$s .= '</p>';
$s .= '</fieldset>';
$s .= '</form>';

$s .= '<form action="#top" method="get">';
$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'Batch';
$s .= '</legend>';
$s .= '<p role="group">';
$s .= '<button' . ($batch === '*' ? ' disabled' : "") . ' name="batch" type="submit" value="*">*</button>';
$folders = glob(PATH . D . 'from' . D . $test . D . '*', GLOB_ONLYDIR);
usort($folders, 'strnatcmp');
foreach ($folders as $v) {
    $s .= ' <button' . ($batch === ($v = basename($v)) ? ' disabled' : "") . ' name="batch" type="submit" value="' . htmlspecialchars($v) . '">' . htmlspecialchars($v) . '</button>';
}
$s .= '</p>';
$s .= '</fieldset>';
$s .= '<input name="block" type="hidden" value="' . ((int) $block) . '">';
$s .= '<input name="line" type="hidden" value="' . htmlspecialchars($line) . '">';
$s .= '<input name="test" type="hidden" value="' . htmlspecialchars($test) . '">';
$s .= '<input name="view" type="hidden" value="' . htmlspecialchars($view) . '">';
$s .= '</form>';

$s .= '<main>';

$error = 0;

foreach ($files as $file) {
    $raws = file_get_contents($file);
    $raws = strtr($raws, ["\n" => 'CR' === $line ? "\r" : ('CRLF' === $line ? "\r\n" : "\n")]);
    $size = strlen($raws);
    $s .= '<div>';
    $s .= '<pre tabindex="0">';
    $s .= '<code>';
    $s .= view($raws);
    $s .= '</code>';
    $s .= '</pre>';
    $end = $start = 0;
    if ('result' === $view) {
        $start = hrtime(true);
        $r = x\markdown\from($raws, ['block' => $block]) ?? "";
        $end = (hrtime(true) - $start) / 1e6;
        $s .= '<iframe srcdoc="' . htmlspecialchars(view_result($r)) . '" tabindex="0"></iframe>';
    } else if ('source' === $view) {
        $start = hrtime(true);
        $r = x\markdown\from($raws, [
            'block' => $block,
            'tab' => 2
        ]) ?? "";
        $end = (hrtime(true) - $start) / 1e6;
        if (is_file($result = substr($file, 0, -2) . 'html') && "" !== ($result = file_get_contents($result))) {
            if ($block && $r !== $result) {
                $s .= '<pre aria-errormessage="" tabindex="0">';
                ++$error;
            } else {
                $s .= '<pre tabindex="0">';
            }
        } else {
            $s .= '<pre tabindex="0">';
        }
        $s .= '<code>';
        $s .= view_source($r);
        $s .= '</code>';
        $s .= '</pre>';
        // file_put_contents(substr($file, 0, -2) . 'html', $r);
    } else {
        $s .= '<pre tabindex="0">';
        $s .= '<code>';
        $start = hrtime(true);
        $lot = [];
        if (!$block) {
            $r = x\markdown\from\row($raws, $lot, x\markdown\from\deep, 0, strlen($raws));
        } else {
            $r = x\markdown\from\rows($raws, $lot, x\markdown\from\deep, 0, strlen($raws));
        }
        $end = (hrtime(true) - $start) / 1e6;
        $s .= view_tree("<?php\n\nreturn " . export($r) . ';');
        $s .= '</code>';
        $s .= '</pre>';
    }
    $s .= '</div>';
    $s .= '<div>';
    $s .= '<p style="color:#' . ($size > 1024 * 10 ? '900' : '090') . ';">Input size ' . $size . ' bytes.</p>';
    $s .= '<p style="color:#' . ($end > 10 ? '900' : '090') . ';">Parsed in ' . round($end, 2) . ' ms.</p>';
    $s .= '</div>';
}

$s .= '</main>';

$s .= '</body>';
$s .= '</html>';

if ($error) {
    $s = \strtr($s, ['</title>' => ' (' . $error . ')</title>']);
}

echo $s;