<?php

declare(strict_types=1);

namespace voku\helper;

/**
 * PhoneticSwedish-Helper-Class
 *
 * @package voku\helper
 */
final class PhoneticSwedish implements PhoneticInterface
{
  /**
   * The code table of "phonetic_word" in the order in which it is applied. What is replaced becomes upper-case,
   * so a later rule still sees the letters that stand around it and never reads a code as a letter.
   * What is not listed, as "sj", "tj" or "v", is its own code.
   *
   * @var array<string, string>
   */
  private $rules = array(
      // /ɧ/
      '/skj|stj|sch|sk(?=[eiyäö])|^sh|^ch(?=[aeiouyåäö])/u' => 'SJ',
      '/(?<!^)[ts]ion/u'                                     => 'SJON',
      // /k/, before the soft "k"
      '/qu/u'                                                => 'KV',
      '/ck|kk|ch|q/u'                                        => 'K',
      // /ɕ/
      '/kj|k(?=[eiyäö])/u'                                   => 'TJ',
      '/c(?=[eiyäö])|z/u'                                    => 'S',
      '/c/u'                                                 => 'K',
      // before the soft "g"
      '/ng/u'                                                => 'NG',
      '/gg/u'                                                => 'G',
      // before the silent "h"
      '/th|dt/u'                                             => 'T',
      '/^ph|^f+/u'                                           => 'F',
      '/ph|f/u'                                              => 'V',
      '/h(?=[^aeiouyåäö])|(?<=[^h])h$/u'                     => '',
      '/w/u'                                                 => 'V',
      // /j/
      '/^[dl]j|gj|g(?=[eiyäö])|(?<=[rl])g(?![aouår])/u'      => 'J',
      '/x+/u'                                                => 'KS',
      '/å/u'                                                 => 'O',
      '/ä/u'                                                 => 'E',
      '/ö+/u'                                                => 'OE',
  );

  /**
   * Phonetic for the swedish language.
   *
   * There is no single published standard for swedish - so this class is an
   * explicitly documented rule set, not an implementation of a named algorithm.
   * It targets the spelling variants that actually split one swedish name into
   * several database rows:
   *
   * - "k" and "c" are one sound            -> "Karlsson" === "Carlsson"
   * - "v" and "w" are one sound            -> "Wallin" === "Vallin"
   * - "qv", "kv" and "qu" are one sound    -> "Lindqvist" === "Lindkvist" === "Lindquist"
   * - "e" and "ä" are hard to keep apart   -> "Persson" === "Pärsson"
   * - a "h" without a vowel is silent      -> "Dahl" === "Dal"
   * - a doubled consonant is inaudible     -> "Karlsson" === "Karlson"
   *
   * The key alphabet:
   * ==============================================================
   * Key  Sound        Written in swedish as
   * ---  -----------  ----------------------------------------
   * O    /u/, /o/     o, å
   * E    /e/, /ɛ/     e, ä, æ
   * OE   /ø/          ö, ø
   * Y    /y/          y, ü
   * TJ   /ɕ/          k (before e,i,y,ä,ö), tj, kj
   * K    /k/          k (before a,o,u,å or a consonant), ck, kk, c, ch, q
   * KV   /kv/         kv, qv, qu, qw
   * J    /j/          j, g (before e,i,y,ä,ö), gj, hj, dj and lj (at the
   *                   start), g after r or l (not before a,o,u,å,r)
   * G    /ɡ/          g (before a,o,u,å or a consonant), gg
   * NG   /ŋ/          ng
   * SJ   /ɧ/          sk (before e,i,y,ä,ö), sj, skj, stj, sch,
   *                   sh (at the start), ch (at the start, before a
   *                   vowel), tion and sion (not at the start)
   * SK   /sk/         sk (before a,o,u,å or a consonant)
   * F    /f/          f, ph (at the start)
   * V    /v/          v, w, hv, and f, ph (not at the start)
   * S    /s/          s, z, c (before e,i,y,ä,ö)
   * T    /t/          t, th, dt
   * KS   /ks/         x
   * --------------------------------------------------------------
   *
   * Additional rules:
   * - "k", "g" and "sk" are soft or hard by the letter in the word, so "ö" is
   *   soft ("kök") although its key starts with an "O". The rule is the same
   *   inside a word, although an unstressed "ke" or "ge" is often spoken hard
   *   ("Åke"): for real surnames a finer rule found no more variants.
   * - "å", "ä" and "ö" are letters of their own, and every swedish keyboard has
   *   them. "a" and "å" are different sounds, so "Akerlund" does not find
   *   "Åkerlund": a query has to contain "å", "ä" and "ö".
   * - a double letter is written once.
   * - every char that is not a letter is removed.
   *
   * The table was checked against the pronunciation of swedish words in
   * Wiktionary, and against the one that the speech program eSpeak NG gives for
   * the surnames that at least 50 people in Sweden have.
   *
   * @param string $word
   *
   * @return string
   */
  public function phonetic_word($word): string
  {
    // init
    $word = (string)$word;

    if (!isset($word[0])) {
      return '';
    }

    //
    // 1. normalize: valid UTF-8 -> lowercase -> only "a" to "z", "å", "ä" and "ö"
    //

    $word = (string)\preg_replace('/[^\p{L}\p{M}]+/u', '', UTF8::strtolower(UTF8::filter($word)));
    $word = \str_replace(array('æ', 'ø', 'ü'), array('ä', 'ö', 'y'), $word);
    $word = (string)\preg_replace_callback(
        '/[^a-zåäö]+/u',
        static function (array $match): string {
          return (string)\preg_replace('/[^a-z]/', '', \strtolower(UTF8::to_ascii($match[0])));
        },
        $word
    );

    //
    // 2. calculate the key, and write a double letter only once
    //

    $code = (string)\preg_replace(\array_keys($this->rules), \array_values($this->rules), $word);

    return (string)\preg_replace('/(.)(?=\1)/', '', \strtoupper($code));
  }
}
