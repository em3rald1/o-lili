<!-- o lili lexer.h.php file -->
<!-- Written in 2025. See AUTHORS for a list of authors. -->
<!---->
<!-- To the extent possible under law, the author(s) have dedicated all copyright -->
<!-- and related and neighboring rights to this software to the public domain -->
<!-- worldwide. This software is distributed without any warranty. -->
<!---->
<!-- You should have received a copy of the CC0 Public Domain Dedication along -->
<!-- with this software. If not, see -->
<!-- <http://creativecommons.org/publicdomain/zero/1.0/>. -->
#ifndef _LEXER_H_
#define _LEXER_H_

#include "string_util.h"
#include <ctype.h>
#include <stdlib.h>
#include <string.h>

enum tokentype { PUNCTUATION, WORD };

struct token {
  int type;
  char *value;
};

struct tokens {
  struct token **toks;
  int capacity;
  int amount;
};

struct token *token_new(int type, char *value) {
  struct token *tok = (struct token *)malloc(sizeof(struct token));
  tok->type = type;
  tok->value = value;
  return tok;
}

struct tokens *tokens_new(int capacity) {
  struct tokens *toks = (struct tokens *)malloc(sizeof(struct tokens));
  toks->toks = (struct token **)malloc((capacity + 1) * sizeof(struct token *));
  toks->capacity = capacity;
  toks->amount = 0;
  memset(toks->toks, 0, (capacity + 1) * sizeof(struct token *));
  return toks;
}

void tokens_append(struct tokens *toks, struct token *tok) {
  if (toks->capacity == toks->amount) {
    toks->capacity *= 2;
    toks->toks =
        realloc(toks->toks, (toks->capacity + 1) * sizeof(struct token *));
  }

  toks->toks[toks->amount++] = tok;
}

int str_isletter(char c) {
  if (c >= 'a' && c <= 'z')
    return 1;
  if (c >= 'A' && c <= 'Z')
    return 1;
  return 0;
}

int str_ispunctuation(char c) {
  switch (c) {
  case '!': // FALLTHROUGH
  case '"':
  case '(':
  case ')':
  case '-':
  case '.':
  case ':':
  case ';':
  case '?':
    return 1;
  default:
    return 0;
  }
}

struct tokens *tokenize(const char *str) {
  struct tokens *toks = tokens_new(10);
  struct string_builder *builder = string_builder_new(10);
  int is_in_string = 0;

  for (int i = 0; str[i] != 0; i += 1) {
    char c = str[i];
    if (is_in_string == 1) {
      if (str_isletter(c) == 0) {
        struct token *tok = token_new(WORD, builder->str);
        tokens_append(toks, tok);
        free(builder);
        builder = string_builder_new(10);
        is_in_string = 0;
        if (str_ispunctuation(c)) {
          char *s = malloc(2 * sizeof(char));
          s[0] = c;
          s[1] = 0;
          tok = token_new(PUNCTUATION, s);
          tokens_append(toks, tok);
        }
      } else {
        string_builder_append(builder, c);
      }
    } else {
      if (str_isletter(c) == 1) {
        is_in_string = 1;
        string_builder_append(builder, c);
      } else {
        if (str_ispunctuation(c)) {
          char *s = malloc(2 * sizeof(char));
          s[0] = c;
          s[1] = 0;
          struct token *tok = token_new(PUNCTUATION, s);
          tokens_append(toks, tok);
        }
      }
    }
    // switch (c) {
    // case ' ':
    // case '\n':
    // case '\t':
    // case '\r':
    //   if (is_in_string) {
    //     struct token *tok = token_new(WORD, builder->str);
    //     tokens_append(toks, tok);
    //     free(builder);
    //     builder = string_builder_new(10);
    //     is_in_string = 0;
    //   }
    //   break;
    // case ',':
    // case '.':
    // case ':':
    // case '!':
    // case '?': {
    //   if (is_in_string) {
    //     struct token *tok = token_new(WORD, builder->str);
    //     tokens_append(toks, tok);
    //     free(builder);
    //     builder = string_builder_new(10);
    //     is_in_string = 0;
    //   }
    //   char *s = malloc(2 * sizeof(char));
    //   s[0] = c;
    //   s[1] = 0;
    //   struct token *tok = token_new(PUNCTUATION, s);
    //   tokens_append(toks, tok);
    //   break;
    // }
    // default: {
    //   if (is_in_string == 1) {
    //     string_builder_append(builder, c);
    //   } else {
    //     is_in_string = 1;
    //     string_builder_append(builder, c);
    //   }
    //   break;
    // }
    // }
  }

  return toks;
}

#endif // _LEXER_H_
