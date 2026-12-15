CC=gcc
CFLAGS=-Wall -Wextra
PREFIX=/usr
SRC=src/main.c src/utils.c

all:sayHelloPresentation
sayHelloPresentation:$(SRC)
	$(CC) $(CFLAGS) $(SRC) -I include -o sayHelloPresentation
install:
	mkdir -p $(DESTDIR)$(PREFIX)/bin
	cp sayHelloPresentation $(DESTDIR)$(PREFIX)/bin/
clean:
	rm -f sayHelloPresentation












