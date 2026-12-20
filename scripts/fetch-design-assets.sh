#!/usr/bin/env bash
# One-time copy of the live site's design files (CSS, JS, images) into this repo.
# Run by .github/workflows/fetch-assets.yml. Only design assets, no PHP code.
set -euo pipefail
SRC="${SRC:-https://chatturai.com}"
files=(
  themes/advanced/css/style.css themes/advanced/js/home.js themes/advanced/js/nav.js
  themes/advanced/img/grain.svg themes/advanced/img/logo.svg themes/classic/assets/images/favicon.png
  themes/main/js/meta.js
  media/img/decath_promise.png media/img/nike_shoes.jpg media/img/beauty.jpg media/img/testimonials.png
  media/team/nitish_final_2.jpg media/team/harman_final.jpg media/team/karthik_final.jpg
  media/team/varun_final.jpg media/team/rakesh_final_2.jpg
  themes/classic/assets/images/big-icon.jpg
  $(for i in $(seq 1 14); do echo media/t/t_$i.png; done)
)
for f in "${files[@]}"; do
  mkdir -p "$(dirname "$f")"
  curl -fsSL --retry 3 "$SRC/$f" -o "$f"
  echo "ok $f"
done
# 1797755855
