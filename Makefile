# o lili Makefile   
# Written in 2025. See AUTHORS for a list of authors.
#
# To the extent possible under law, the author(s) have dedicated all copyright
# and related and neighboring rights to this software to the public domain
# worldwide. This software is distributed without any warranty.
#
# You should have received a copy of the CC0 Public Domain Dedication along
# with this software. If not, see
# <http://creativecommons.org/publicdomain/zero/1.0/>.

PHPCC ?= php
CC ?= gcc
BINFILE ?= o-lili
PHPHFILES = $(wildcard *.h.php)
HFILES = $(PHPHFILES:.h.php=.h)
PHPFILES = $(wildcard *.c.php)
CFILES = $(PHPFILES:.c.php=.c)
OBJ = $(CFILES:.c=.o)

CFLAGS = -D_POSIX_C_SOURCE=200809L -D_XOPEN_SOURCE=700 -std=c99 -O2 -g -Wall -Wpedantic

all: options $(HFILES) $(BINFILE) 

options:
	@echo "$(BINFILE) build options"
	@echo "CFLAGS = $(CFLAGS)"
	@echo "$(PHPFILES) $(CFILES) $(OBJ)"
	@echo

headers: $(HFILES)

%.h: %.h.php
	$(PHPCC) $< > $@

%.c: %.c.php
	$(PHPCC) $< > $@

%.o: %.c
	$(CC) -c $(CFLAGS) $<

$(BINFILE): $(OBJ)
	$(CC) -o $@ $(OBJ)

clean:
	rm -f $(CFILES) $(BINFILE) $(OBJ) $(HFILES)

release: $(HFILES) $(BINFILE)
	rm -f $(CFILES) $(OBJ) $(HFILES)
 
