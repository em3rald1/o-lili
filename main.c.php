<!-- o lili main.c.php file -->
<!-- Written in 2025. See AUTHORS for a list of authors. -->
<!---->
<!-- To the extent possible under law, the author(s) have dedicated all copyright -->
<!-- and related and neighboring rights to this software to the public domain -->
<!-- worldwide. This software is distributed without any warranty. -->
<!---->
<!-- You should have received a copy of the CC0 Public Domain Dedication along -->
<!-- with this software. If not, see -->
<!-- <http://creativecommons.org/publicdomain/zero/1.0/>. -->

#include "dictionary.h"
#include "lexer.h"
#include "string_util.h"
#include <stdio.h>

void print_help(char *exe) {
  printf("usage: %s <COMMAND> [INFILE] [OUTFILE]\n", exe);
  printf("\n");
  printf("optional arguments:\n");
  printf("\tINFILE :  \tinput file, if not present, uses the stdin\n");
  printf("\tOUTFILE:  \toutput file, if not present, uses the stdout\n");
  printf("\n");
  printf("commands:\n");
  printf(
      "\tencode, e:\tencodes the input file and outputs to the output file\n");
  printf(
      "\tdecode, d:\tdecodes the input file and outputs to the output file\n");
}

int encode(char *buffer, FILE *in, FILE *out) {
  if (fgets(buffer, 512, in) == NULL)
    return 1;
  struct tokens *toks = tokenize(buffer);
  for (int i = 0; i < toks->amount; i += 1) {
    struct token *tok = toks->toks[i];
    unsigned char byte = tp_encode(tok->value);
    if (byte != 0) {
      fprintf(out, "%c", byte);
    }
  }
  return 0;
}

int decode(char *buffer, FILE *in, FILE *out) {
  if (fgets(buffer, 512, stdin) == NULL)
    return 1;
  for (int i = 0; buffer[i] != 0; i += 1) {
    char *s = tp_decode(buffer[i]);
    fprintf(out, "%s ", s);
    free(s);
  }
  return 0;
}

int main(int argc, char **argv) {
  if (argc == 1) {
    print_help(argv[0]);
    return 0;
  }

  if (argc == 2) { // only mode is passed, use stdin and stdout
    char *command = argv[1];
    char buffer[512] = {0};
    if (strcmp(command, "encode") == 0 || strcmp(command, "e") == 0) {
      while (1) {
        if (encode(buffer, stdin, stdout) == 1)
          break;
      }
    } else if (strcmp(command, "decode") == 0 || strcmp(command, "d") == 0) {
      while (1) {
        if (decode(buffer, stdin, stdout) == 1)
          break;
      }
    } else {
      printf("unknown command: %s\n", command);
      return 1;
    }
  }

  if (argc == 3) { // mode and input file are passed, stdout for output
    char *command = argv[1];
    char buffer[512] = {0};
    char *infilepath = argv[2];
    FILE *infile = fopen(infilepath, "r");
    if (infile == NULL) {
      printf("file %s could not be found\n", infilepath);
      return 1;
    }

    if (strcmp(command, "encode") == 0 || strcmp(command, "e") == 0) {
      while (1) {
        if (encode(buffer, infile, stdout) == 1)
          break;
      }
    } else if (strcmp(command, "decode") == 0 || strcmp(command, "d") == 0) {
      while (1) {
        if (decode(buffer, infile, stdout) == 1)
          break;
      }
    } else {
      printf("unknown command: %s\n", command);
      return 1;
    }
  }

  if (argc >= 4) { // mode, input and output files are passed
    char *command = argv[1];
    char buffer[512] = {0};
    char *infilepath = argv[2];
    char *outfilepath = argv[3];
    FILE *infile = fopen(infilepath, "r");
    FILE *outfile = fopen(outfilepath, "w");

    if (infile == NULL) {
      printf("file %s could not be found\n", infilepath);
      return 1;
    }

    if (outfile == NULL) {
      printf("file %s could not be found\n", outfilepath);
      return 1;
    }

    if (strcmp(command, "encode") == 0 || strcmp(command, "e") == 0) {
      while (1) {
        if (encode(buffer, infile, outfile) == 1)
          break;
      }
    } else if (strcmp(command, "decode") == 0 || strcmp(command, "d") == 0) {
      while (1) {
        if (decode(buffer, infile, outfile) == 1)
          break;
      }
    } else {
      printf("unknown command: %s\n", command);
      return 1;
    }
  }

  return 0;
}
