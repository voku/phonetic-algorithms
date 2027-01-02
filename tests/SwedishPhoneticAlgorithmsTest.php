<?php

use voku\helper\Phonetic;
use voku\helper\PhoneticSwedish;

/**
 * Class SwedishPhoneticAlgorithmsTest
 */
class SwedishPhoneticAlgorithmsTest extends \PHPUnit\Framework\TestCase
{
  /**
   * One group per row of the code table in the class docblock.
   *
   * @return array
   */
  public function ruleProvider(): array
  {
    return [
      # "o" and "å" = "O"
      ['bo', 'BO'],
      ['ål', 'OL'],
      # "e" and "ä" = "E"
      ['ren', 'REN'],
      ['här', 'HER'],
      ['Lærke', 'LERTJE'], // the danish "æ" is the same letter
      # "ö" = "OE"
      ['öl', 'OEL'],
      ['Møller', 'MOELER'], // the danish "ø" is the same letter
      # "y" and "ü" = "Y"
      ['ny', 'NY'],
      ['Müller', 'MYLER'],
      # "k" before e,i,y,ä,ö, "tj" and "kj" = /ɕ/ = "TJ"
      ['kedja', 'TJEDJA'],
      ['kind', 'TJIND'],
      ['kyrka', 'TJYRKA'],
      ['källa', 'TJELA'],
      ['kök', 'TJOEK'],
      ['köpa', 'TJOEPA'],
      ['tjära', 'TJERA'],
      ['kjol', 'TJOL'],
      # "k" and "c" before a,o,u,å or a consonant, "ck", "kk", "ch" and "q" = /k/ = "K"
      ['katt', 'KAT'],
      ['ko', 'KO'],
      ['kung', 'KUNG'],
      ['kål', 'KOL'],
      ['klok', 'KLOK'],
      ['cola', 'KOLA'],
      ['backe', 'BAKE'],
      ['Mikkelsen', 'MIKELSEN'],
      ['Christer', 'KRISTER'],
      ['Michael', 'MIKAEL'],
      ['Iraq', 'IRAK'],
      # "qv", "qu" and "kv" = "KV"
      ['Qvist', 'KVIST'],
      ['Quist', 'KVIST'],
      ['kvist', 'KVIST'],
      ['Lindqwist', 'LINDKVIST'],
      # "g" before e,i,y,ä,ö, "gj", "dj", "hj" and "lj" at the start, "g" after "r" or "l" = /j/ = "J"
      ['ge', 'JE'],
      ['gift', 'JIVT'],
      ['gynna', 'JYNA'],
      ['gäst', 'JEST'],
      ['göra', 'JOERA'],
      ['gjort', 'JORT'],
      ['djur', 'JUR'],
      ['hjul', 'JUL'],
      ['ljus', 'JUS'],
      ['berg', 'BERJ'],
      ['Bergman', 'BERJMAN'],
      ['helg', 'HELJ'],
      # "g" before a,o,u,å or a consonant and "gg" = /ɡ/ = "G"
      ['gata', 'GATA'],
      ['god', 'GOD'],
      ['gul', 'GUL'],
      ['gå', 'GO'],
      ['glas', 'GLAS'],
      ['ägg', 'EG'],
      ['Bagge', 'BAGE'],
      ['Helga', 'HELGA'],
      ['Ahlgren', 'ALGREN'],
      ['Berggren', 'BERGREN'],
      # "ng" = /ŋ/ = "NG"
      ['Inger', 'INGER'],
      # "sk" before e,i,y,ä,ö, "sj", "skj", "stj", "sch", "sh" and "ch" at the start, "tion", "sion" = /ɧ/ = "SJ"
      ['sked', 'SJED'],
      ['skiva', 'SJIVA'],
      ['sky', 'SJY'],
      ['skär', 'SJER'],
      ['skön', 'SJOEN'],
      ['sjö', 'SJOE'],
      ['skjorta', 'SJORTA'],
      ['stjärna', 'SJERNA'],
      ['schema', 'SJEMA'],
      ['shoppa', 'SJOPA'],
      ['dusch', 'DUSJ'],
      ['chef', 'SJEV'],
      ['station', 'STASJON'],
      ['pension', 'PENSJON'],
      ['mission', 'MISJON'],
      ['tionde', 'TIONDE'], // not at the start of a word
      ['Karlshamn', 'KARLSHAMN'], // "s" and "h" of two words
      # "sk" before a,o,u,å or a consonant = "SK"
      ['skata', 'SKATA'],
      ['skola', 'SKOLA'],
      ['skur', 'SKUR'],
      ['skål', 'SKOL'],
      ['skriva', 'SKRIVA'],
      # "f" and "ph" at the start = /f/ = "F"
      ['Falk', 'FALK'],
      ['Philip', 'FILIP'],
      # "v" and "w", and "f" and "ph" inside the word = "V"
      ['vit', 'VIT'],
      ['hvit', 'VIT'],
      ['Wallin', 'VALIN'],
      ['Löfgren', 'LOEVGREN'],
      ['Joseph', 'JOSEV'],
      # "s", "z" and "c" before e,i,y,ä,ö = /s/ = "S"
      ['son', 'SON'],
      ['zon', 'SON'],
      ['centrum', 'SENTRUM'],
      # "t", "th" and "dt" = /t/ = "T"
      ['tak', 'TAK'],
      ['Thor', 'TOR'],
      ['Brandt', 'BRANT'],
      # "x" = "KS"
      ['Axel', 'AKSEL'],
      # "h" is silent when no vowel follows
      ['hus', 'HUS'],
      ['Dahl', 'DAL'],
      ['Lindh', 'LIND'],
      ['Bergh', 'BERJ'],
      # a double letter is written once
      ['full', 'FUL'],
    ];
  }

  /**
   * @param string $word
   * @param string $expected
   *
   * @dataProvider ruleProvider
   */
  public function testRules($word, $expected)
  {
    $phonetic = new PhoneticSwedish();
    self::assertSame($expected, $phonetic->phonetic_word($word), 'tested: ' . $word);
  }

  /**
   * The letter that follows decides, for every vowel, at the start of a word and inside it.
   */
  public function testSoftAndHardLetters()
  {
    $phonetic = new PhoneticSwedish();
    $soft = ['e' => 'E', 'i' => 'I', 'y' => 'Y', 'ä' => 'E', 'ö' => 'OE'];
    $hard = ['a' => 'A', 'o' => 'O', 'u' => 'U', 'å' => 'O'];

    foreach (['' => '', 'bo' => 'BO'] as $start => $key) {
      foreach ($soft as $vowel => $code) {
        foreach (['k' => 'TJ', 'g' => 'J', 'sk' => 'SJ', 'c' => 'S'] as $letters => $sound) {
          self::assertSame($key . $sound . $code . 'N', $phonetic->phonetic_word($start . $letters . $vowel . 'n'), 'tested: ' . $start . $letters . $vowel . 'n');
        }
      }

      foreach ($hard as $vowel => $code) {
        foreach (['k' => 'K', 'g' => 'G', 'sk' => 'SK', 'c' => 'K'] as $letters => $sound) {
          self::assertSame($key . $sound . $code . 'N', $phonetic->phonetic_word($start . $letters . $vowel . 'n'), 'tested: ' . $start . $letters . $vowel . 'n');
        }

        self::assertSame('BERG' . $code . 'N', $phonetic->phonetic_word('berg' . $vowel . 'n'), 'tested: berg' . $vowel . 'n');
      }
    }

    foreach ($soft + $hard as $vowel => $code) {
      self::assertSame('SJ' . $code . 'N', $phonetic->phonetic_word('ch' . $vowel . 'n'), 'tested: ch' . $vowel . 'n');
      self::assertSame('BOH' . $code . 'N', $phonetic->phonetic_word('boh' . $vowel . 'n'), 'tested: boh' . $vowel . 'n');
    }
  }

  /**
   * @return array
   */
  public function charProvider(): array
  {
    return [
        ['A', 'A'],
        ['B', 'B'],
        ['C', 'K'],
        ['D', 'D'],
        ['E', 'E'],
        ['F', 'F'],
        ['G', 'G'],
        ['H', 'H'],
        ['I', 'I'],
        ['J', 'J'],
        ['K', 'K'],
        ['L', 'L'],
        ['M', 'M'],
        ['N', 'N'],
        ['O', 'O'],
        ['P', 'P'],
        ['Q', 'K'],
        ['R', 'R'],
        ['S', 'S'],
        ['T', 'T'],
        ['U', 'U'],
        ['V', 'V'],
        ['W', 'V'],
        ['X', 'KS'],
        ['Y', 'Y'],
        ['Z', 'S'],
        ['Å', 'O'],
        ['Ä', 'E'],
        ['Ö', 'OE'],
    ];
  }

  /**
   * @param string $char
   * @param string $expected
   *
   * @dataProvider charProvider
   */
  public function testChars($char, $expected)
  {
    $phonetic = new PhoneticSwedish();
    self::assertSame($expected, $phonetic->phonetic_word($char), 'tested: ' . $char);
  }

  /**
   * Surnames and first names that are in use in both spellings.
   */
  public function testNameVariantsCollapse()
  {
    $phonetic = new PhoneticSwedish();

    $groups = [
        ['Åberg', 'Oberg'],
        ['Bäckström', 'Beckström'],
        ['Karlsson', 'Carlsson', 'Karlson'],
        ['Kristina', 'Christina'],
        ['Wallin', 'Vallin'],
        ['Persson', 'Pärsson', 'Pehrsson'],
        ['Lindqvist', 'Lindkvist', 'Lindquist'],
        ['Eriksson', 'Ericsson', 'Ericson', 'Erixon'],
        ['Gustafsson', 'Gustavsson'],
        ['Kjellberg', 'Källberg'],
        ['Hjelm', 'Hjälm'],
        ['Sköld', 'Schöld'],
        ['Zackrisson', 'Zachrisson', 'Zakrisson'],
        ['Wikström', 'Vikström', 'Wickström'],
        ['Berg', 'Bergh'],
    ];

    foreach ($groups as $group) {
      $expected = $phonetic->phonetic_word($group[0]);

      foreach ($group as $variant) {
        self::assertSame($expected, $phonetic->phonetic_word($variant), 'tested: ' . $variant);
      }
    }
  }

  /**
   * Names that do not sound alike keep different keys.
   */
  public function testOtherNamesStayApart()
  {
    $phonetic = new PhoneticSwedish();

    $pairs = [
        ['Öberg', 'Åberg'],
        ['Akerlund', 'Åkerlund'], // "a" and "å" are different sounds, so the query has to contain the "å"
        ['Karlsson', 'Larsson'],
        ['Falk', 'Valk'],
        ['Sköld', 'Skuld'],
        ['Källberg', 'Kallberg'],
    ];

    foreach ($pairs as $pair) {
      self::assertNotSame($phonetic->phonetic_word($pair[0]), $phonetic->phonetic_word($pair[1]), 'tested: ' . \implode(', ', $pair));
    }
  }

  /**
   * A double letter is written once, also where its code has two letters.
   */
  public function testDoubleLetters()
  {
    $phonetic = new PhoneticSwedish();

    foreach ([['Lööf', 'Löf', 'LOEV'], ['Höök', 'Hök', 'HOEK'], ['Sjöö', 'Sjö', 'SJOE'], ['Maxx', 'Max', 'MAKS'], ['Ffrank', 'Frank', 'FRANK'], ['Blåå', 'Blå', 'BLO']] as $names) {
      self::assertSame($names[2], $phonetic->phonetic_word($names[0]), 'tested: ' . $names[0]);
      self::assertSame($names[2], $phonetic->phonetic_word($names[1]), 'tested: ' . $names[1]);
    }

    self::assertSame('BERGA', $phonetic->phonetic_word('Berg' . \str_repeat('a', 50000)));
  }

  /**
   * The key holds only A to Z, and it is empty only when there is no letter.
   */
  public function testKeyAlphabet()
  {
    $phonetic = new PhoneticSwedish();

    foreach (['', ' ', '123', '-', '…', '100 €', '£', '§ 12', '20°', '3×4', '©', null] as $word) {
      self::assertSame('', $phonetic->phonetic_word($word), 'tested: ' . $word);
    }
    self::assertSame('TJOEK', $phonetic->phonetic_word('Kök€')); // a sign does not change the letter before it

    self::assertSame('OBERJ', $phonetic->phonetic_word('ÅBERG'));
    self::assertSame('OBERJ', $phonetic->phonetic_word("A\u{30A}berg")); // the ring as a character of its own
    self::assertSame('OBERJSON', $phonetic->phonetic_word(' Å-berg 2 son!'));
    self::assertSame('LINE', $phonetic->phonetic_word('Linné'));

    $letters = ['a', 'c', 'e', 'f', 'g', 'h', 'i', 'j', 'k', 'l', 'n', 'o', 'p', 'q', 's', 't', 'x', 'z', 'å', 'ä', 'ö', 'é', 'ß', 'ж', "\xC5"];
    foreach ($letters as $first) {
      foreach ($letters as $second) {
        foreach ($letters as $third) {
          self::assertSame(1, \preg_match('/^[A-Z]+$/D', $phonetic->phonetic_word($first . $second . $third)), 'tested: ' . $first . $second . $third);
        }
      }
    }
  }

  public function testLanguageIsAvailable()
  {
    $phonetic = new Phonetic('sv');

    self::assertSame('SJOEBERJ', $phonetic->phonetic_word('Sjöberg'));
    self::assertSame(['Carlsson' => 'Karlsson'], $phonetic->phonetic_matches('Karlsson', ['Carlsson', 'Larsson']));
  }
}
