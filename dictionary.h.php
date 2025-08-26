<!-- o lili dictionary.h.php file -->
<!-- Written in 2025. See AUTHORS for a list of authors. -->
<!---->
<!-- To the extent possible under law, the author(s) have dedicated all copyright -->
<!-- and related and neighboring rights to this software to the public domain -->
<!-- worldwide. This software is distributed without any warranty. -->
<!---->
<!-- You should have received a copy of the CC0 Public Domain Dedication along -->
<!-- with this software. If not, see -->
<!-- <http://creativecommons.org/publicdomain/zero/1.0/>. -->
#ifndef _TPCOMPRESSOR_DICTIONARY_H_
#define _TPCOMPRESSOR_DICTIONARY_H_

#include <stdlib.h>
#include <string.h>
#include <strings.h>
<?php 
  global $toki_words;
  $toki_words = [
    '',
    'a',
    'akesi',
    'ala',
    'alasa',
    'ale',
    'anpa',
    'ante',
    'anu',
    'awen',
    'e',
    'en',
    'esun',
    'ijo',
    'ike',
    'ilo',
    'insa',
    'jaki',
    'jan',
    'jelo',
    'jo',
    'kala',
    'kalama',
    'kama',
    'kasi',
    'ken',
    'kepeken',
    'kili',
    'kiwen',
    'ko',
    'kon',
    'kule',
    'kulupu',
    'kute',
    'la',
    'lape',
    'laso',
    'lawa',
    'len',
    'lete',
    'li',
    'lili',
    'linja',
    'lipu',
    'loje',
    'lon',
    'luka',
    'lukin',
    'lupa',
    'ma',
    'mama',
    'mani',
    'mi',
    'moku',
    'moli',
    'monsi',
    'mu',
    'mun',
    'musi',
    'mute',
    'nanpa',
    'nasa',
    'nasin',
    'nena',
    'ni',
    'nimi',
    'noka',
    'o',
    'olin',
    'ona',
    'open',
    'pakala',
    'pali',
    'palisa',
    'pan',
    'pana',
    'pi',
    'pilin',
    'pimeja',
    'pini',
    'pipi',
    'poka',
    'poki',
    'pona',
    'pu',
    'sama',
    'seli',
    'selo',
    'seme',
    'sewi',
    'sijelo',
    'sike',
    'sin',
    'sina',
    'sinpin',
    'sitelen',
    'sona',
    'soweli', #eee mentione'd
    'suli',
    'suno',
    'supa',
    'suwi',
    'tan',
    'taso',
    'tawa',
    'telo',
    'tenpo',
    'toki',
    'tomo',
    'tu',
    'unpa',
    'uta',
    'utala',
    'walo',
    'wan',
    'waso',
    'wawa',
    'weka',
    'wile',
    'kijetesantakalu',
    'kin',
    'kipisi',
    'ku',
    'leko',
    'meli',
    'mije',
    'misikeke',
    'monsuta',
    'n',
    'namako',
    'soko',
    'tonsi',
    'ali',
    'epiku',
    'jasima',
    'lanpan',
    'linluwi',
    'majuna',
    'meso',
    'nimisin',
    'oko',
    'su',
    'apeja',
    'isipin',
    'jami',
    'jonke',
    'kamalawala',
    'kapesi',
    'kiki',
    'kokosila',
    'konwe',
    'kulijo',
    'melome',
    'mijomi',
    'misa',
    'mulapisu',
    'nja',
    'ojuta',
    'oke',
    'omekapo',
    'owe',
    'pake',
    'pakola',
    'penpo',
    'pika',
    'po',
    'powe',
    'puwa',
    'san',
    'soto',
    'sutopatikuna',
    'taki',
    'te',
    'teje',
    'to',
    'unu',
    'usawi',
    'wa',
    'wasoweli', # eee mentioned again???
    'wekama',
    'wuwojiti',
    'yupekosi',
    ':',
    '!',
    '\\"',
    '(',
    ')',
    '-',
    '.',
    ';',
    '?'
    
  ];
  ?>

      unsigned char tp_encode(char *str) {
    if (strlen(str) == 0)
      return <?php echo array_search('', $toki_words);
    ?> ;
<?php 
    foreach ($toki_words as $index => $key) {
      echo "if (strcasecmp(str, \"$key\") == 0) return $index;\n";
    }
    ?> return <?php echo array_search('', $toki_words);
    ?>;
  }
  char *tp_decode(unsigned char word) {
    char *str = (char *)malloc(16 * sizeof(char));
    switch (word) {
      <?php foreach ($toki_words as $index => $key) {
        echo "case $index:\n";
        echo "strcpy(str, \"$key\");";
        echo "break;";
      }
      ?> default: strcpy(str, "null");
      break;
    }
    return str;
  }

#endif // _TPCOMPRESSOR_DICTIONARY_H_
