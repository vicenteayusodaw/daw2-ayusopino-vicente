#!/bin/bash

docker run -d --name poc-mvc -p 8080:80 -v "$PWD":/var/www/html/poc_mvc dwes:poc_mvc
