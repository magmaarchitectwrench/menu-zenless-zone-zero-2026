#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# 4jgb-a730
