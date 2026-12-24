<?php
// Sends old appledentalvzm.in blog links to the matching page on this website.
function apple_fix_old_links($html) {
    $t = '-Treatment-In-Vizianagaram';
    $byText = [
        'orthodontic treatments in vizianagaram' => '/Braces' . $t,
        'invisalign treatment in vizianagaram' => '/Clear-Aligners-In-Vizianagaram',
        'teeth whitening using laser treatment' => '/Teeth-Whitening' . $t,
        'laser dental treatment in vizianagaram' => '/Laser-Dentistry' . $t,
        'affordable wisdom tooth extraction in vizianagaram' => '/Tooth-Extraction' . $t,
        'dr. kalyan chakravarty' => '/About',
    ];
    $byPath = [
        'rootcanal_treatment_in_vizianagaram' => '/Rootcanal' . $t,
        'tooth_extraction' => '/Tooth-Extraction' . $t,
        'about1' => '/About',
        'dental_implants_treatment_in_vizianagaram' => '/Dental-Implants' . $t,
        'teeth_whitening_treatment_in_vizianagaram' => '/Teeth-Whitening' . $t,
        'dentalcrown_bridge_treatment_in_vizianagaram' => '/Dental-Crown-Bridge' . $t,
    ];
    $out = preg_replace_callback(
        '~<a\b([^>]*?)href=(["\'])https?://www\.appledentalvzm\.in/?([^"\']*)\2([^>]*)>(.*?)</a>~is',
        function ($m) use ($byText, $byPath) {
            $text = html_entity_decode(strip_tags($m[5]), ENT_QUOTES, 'UTF-8');
            $text = trim(preg_replace('/[\s\x{00A0}]+/u', ' ', $text));
            if ($text === '' || preg_match('/^[.,:;]+$/', $text)) {
                return $m[5]; // no real link text, so keep only the content
            }
            $url = $byText[strtolower($text)] ?? $byPath[$m[3]] ?? '/';
            return '<a' . $m[1] . 'href="' . $url . '"' . $m[4] . '>' . $m[5] . '</a>';
        },
        $html
    );
    return $out === null ? $html : $out;
}
ob_start('apple_fix_old_links');
