<!-- o lili string_util.h.php file -->
<!-- Written in 2025. See AUTHORS for a list of authors. -->
<!---->
<!-- To the extent possible under law, the author(s) have dedicated all copyright -->
<!-- and related and neighboring rights to this software to the public domain -->
<!-- worldwide. This software is distributed without any warranty. -->
<!---->
<!-- You should have received a copy of the CC0 Public Domain Dedication along -->
<!-- with this software. If not, see -->
<!-- <http://creativecommons.org/publicdomain/zero/1.0/>. -->
#ifndef _STRING_UTIL_H_
#define _STRING_UTIL_H_

#include <stdio.h>
#include <stdlib.h>
#include <string.h>

struct string_builder {
  int capacity;
  int length;
  char *str;
};

char **split_str(char *str) {
  int count = 0;
  char *strclone = strdup(str);

  char *tok = strtok(strclone, " \t\n\r");
  while (tok != NULL) {
    count += 1;
    tok = strtok(NULL, " \t\n\r");
  }

  free(strclone);
  strclone = strdup(str);
  char **strs = (char **)malloc((count + 1) * sizeof(char *));

  tok = strtok(strclone, " \t\n\r");
  int i = 0;
  while (tok != NULL) {
    strs[i] = tok;
    i += 1;
    tok = strtok(NULL, " \t\n\r");
  }
  strs[i] = NULL;
  return strs;
}

int strs_count(char **strs) {
  int count = 0;
  for (int i = 0; strs[i] != NULL; i += 1) {
    count += 1;
  }
  return count;
}

struct string_builder *string_builder_new(int capacity) {
  struct string_builder *builder =
      (struct string_builder *)malloc(sizeof(struct string_builder));
  builder->length = 0;
  builder->capacity = capacity;
  builder->str = malloc((capacity + 1) * sizeof(char));
  memset(builder->str, 0, (capacity + 1) * sizeof(char));
  return builder;
}

void string_builder_append(struct string_builder *builder, char c) {
  if (builder->length == builder->capacity) {
    builder->capacity *= 2;
    builder->str =
        realloc(builder->str, (builder->capacity + 1) * sizeof(char));
  }
  builder->str[builder->length++] = c;
  builder->str[builder->length] = 0;
}

#endif // _STRING_UTIL_H_
