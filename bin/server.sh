#!/bin/bash

public_path=$(realpath $(dirname $0)/../public)

php -S localhost:8000 -t $public_path
