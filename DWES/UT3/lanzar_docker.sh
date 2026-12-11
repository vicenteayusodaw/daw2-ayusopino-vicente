#!/bin/bash

MSYS_NO_PATHCONV=1 docker run -d --name poc-mvc -p 8080:80 \ -v "$(pwd -W):/var/www/html/poc_mvc" dwes:poc_mvc