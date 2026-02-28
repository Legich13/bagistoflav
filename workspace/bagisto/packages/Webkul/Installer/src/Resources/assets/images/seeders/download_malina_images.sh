#!/usr/bin/env bash
# Download unique images from malina66.ru for Bagisto seeders.
# Usage: run from repo root or pass SEEDERS_ROOT as first argument.

set -e
SEEDERS_ROOT="${1:-$(cd "$(dirname "$0")" && pwd)}"
UA="Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36"
BASE="https://www.malina66.ru"

download() {
  local url="$1"
  local out="$2"
  if [[ -z "$url" || -z "$out" ]]; then return 1; fi
  if [[ "$url" != http* ]]; then url="$BASE$url"; fi
  mkdir -p "$(dirname "$out")"
  echo "Downloading: $out"
  curl -sL -A "$UA" -o "$out" "$(printf '%s' "$url" | sed 's/ /%20/g')"
}

# Sliders (2) — только Подписка на ТГ и d2 с malina66.ru
download "$BASE/upload/iblock/345/fd928bywg3t3662aixhnnfgpj090s7sh/Подписка%20на%20ТГ_9_1920.webp" "$SEEDERS_ROOT/theme/sliders/ru/1.webp"
download "$BASE/upload/resize_cache/webp/iblock/1e4/etov4modzye614fty9bgnncn1u2sba9i/d2.webp" "$SEEDERS_ROOT/theme/sliders/ru/2.webp"
rm -f "$SEEDERS_ROOT/theme/sliders/ru/3.webp" "$SEEDERS_ROOT/theme/sliders/ru/4.webp" "$SEEDERS_ROOT/theme/sliders/en/3.webp" "$SEEDERS_ROOT/theme/sliders/en/4.webp"
for i in 1 2; do cp -f "$SEEDERS_ROOT/theme/sliders/ru/$i.webp" "$SEEDERS_ROOT/theme/sliders/en/$i.webp"; done

# Categories 2-9 (8)
download "$BASE/upload/iblock/dee/q28vhp5juiszm08pd6davxchrn8lhdrc/buket-garmoniya-iz-.jpg" "$SEEDERS_ROOT/categories/2.webp"
download "$BASE/upload/iblock/07f/sr9vn90lof7s6owe8del0x5cy8gw15rm/shlyapnaya-korobka-ariel-iz-solidago-astilba-belaya.jpg" "$SEEDERS_ROOT/categories/3.webp"
download "$BASE/upload/iblock/09f/wam37hep2wzjdcabzznb3bk2huxvpzvs/korzina-luchshey-na-svete-iz-roza-pionovidnaya-persikovaya-roza-pionovidnaya-sirenevaya.png" "$SEEDERS_ROOT/categories/4.webp"
download "$BASE/upload/iblock/963/mmtby56e4yqm3caie3c7laxvpnr379uy/kompozitsiya-v-sumochkakh-izyashchnaya-iz-.jpg" "$SEEDERS_ROOT/categories/5.webp"
download "$BASE/upload/iblock/697/zvm9repy1iq674r3ivicsjzpe9k7ju3v/0144%20(2024.05.15).jpg" "$SEEDERS_ROOT/categories/6.webp"
download "$BASE/upload/iblock/ce6/n3x55930njate2i92ajqmkirtabjtjdn/Корпоративные-подарки-на-8-марта_8_1920-min%20(1).webp" "$SEEDERS_ROOT/categories/7.webp"
download "$BASE/upload/iblock/758/f9k4il4pujryu2mq94nb9bcobh8qnlpc/big-buket-nikson-iz-roza-krasnaya-40-50-sm-kolos-pshenitsy.jpg" "$SEEDERS_ROOT/categories/8.webp"
download "$BASE/upload/iblock/416/1150ss1xo6oiytzxqeymhud9gtb837vp/E1_3_1920.jpg" "$SEEDERS_ROOT/categories/9.webp"

# Static 1-10 (reuse category-like + promo)
download "$BASE/upload/iblock/dee/q28vhp5juiszm08pd6davxchrn8lhdrc/buket-garmoniya-iz-.jpg" "$SEEDERS_ROOT/theme/static/ru/1.webp"
download "$BASE/upload/iblock/07f/sr9vn90lof7s6owe8del0x5cy8gw15rm/shlyapnaya-korobka-ariel-iz-solidago-astilba-belaya.jpg" "$SEEDERS_ROOT/theme/static/ru/2.webp"
download "$BASE/upload/iblock/276/2xsp6scuxe66bro3aiksjzbc5255ie42/korzinka-1001-tyupan-iz-tyulpan-tsvetnoy-miks-korzina-maksimalnaya.jpg" "$SEEDERS_ROOT/theme/static/ru/3.webp"
download "$BASE/upload/iblock/963/mmtby56e4yqm3caie3c7laxvpnr379uy/kompozitsiya-v-sumochkakh-izyashchnaya-iz-.jpg" "$SEEDERS_ROOT/theme/static/ru/4.webp"
download "$BASE/upload/iblock/697/zvm9repy1iq674r3ivicsjzpe9k7ju3v/0144%20(2024.05.15).jpg" "$SEEDERS_ROOT/theme/static/ru/5.webp"
download "$BASE/upload/iblock/ce6/n3x55930njate2i92ajqmkirtabjtjdn/Корпоративные-подарки-на-8-марта_8_1920-min%20(1).webp" "$SEEDERS_ROOT/theme/static/ru/6.webp"
download "$BASE/upload/iblock/345/fd928bywg3t3662aixhnnfgpj090s7sh/Подписка%20на%20ТГ_9_1920.webp" "$SEEDERS_ROOT/theme/static/ru/7.webp"
download "$BASE/upload/iblock/f61/xbo8z3q61iouvfwgod838b3zu0fdqhll/big-buket-printsessa-miya-iz-.jpg" "$SEEDERS_ROOT/theme/static/ru/8.webp"
download "$BASE/upload/iblock/29e/8hhmp5r14j0qbbxsk5r8abpammx1tp7n/big-buket-sofiya-iz-.jpg" "$SEEDERS_ROOT/theme/static/ru/9.webp"
download "$BASE/upload/iblock/3c5/w48gep4iu64rgdwfjkubok64th7175vq/big-buket-lui-iz-roza-kustovaya-belaya-upakovka.jpg" "$SEEDERS_ROOT/theme/static/ru/10.webp"

# Products 1-30
download "$BASE/upload/iblock/dee/q28vhp5juiszm08pd6davxchrn8lhdrc/buket-garmoniya-iz-.jpg" "$SEEDERS_ROOT/products/1.webp"
download "$BASE/upload/iblock/019/kafhuxdm0ix83ooopyxceqv4q64uyf4x/buket-beloe-solntse-pustyni-iz-11-zhyeltykh-tyulpanov-iz-tyulpan-zheltyy-oformlenie.jpg" "$SEEDERS_ROOT/products/2.webp"
download "$BASE/upload/iblock/040/w1fqpcxzaqp9f2ftd2ai4w8bdoes20jd/buket-ty-moya-iz-gortenziya-kolumbiya-rozovaya-eustoma-belaya.jpg" "$SEEDERS_ROOT/products/3.webp"
download "$BASE/upload/iblock/ab7/m0nqz0louklnr25rloaqnn2kl2osyd6x/buket-briosh-iz-gvozdika-sirenevaya-fioletovaya-tyulpan-belyy.jpg" "$SEEDERS_ROOT/products/4.webp"
download "$BASE/upload/iblock/ef9/c6iocpzrysm5mf38msmkynpy5smwprx6/buket-vishnevye-orkhidei-iz-orkhideya-tsimbidium-rozovaya-tsvetok-fistashka.jpg" "$SEEDERS_ROOT/products/5.webp"
download "$BASE/upload/iblock/119/1b1u8fik95v8rk90fo20gicx2u855dwr/buket-iz-101-tyulpana-tsvetushchie-polya-iz-tyulpan-belyy-tyulpan-krasnyy.jpg" "$SEEDERS_ROOT/products/6.webp"
download "$BASE/upload/iblock/97a/rq8dxldpy3iz8icw2nlhxwuoxicf3jef/gigantskaya-roza-iz-roza-krasnaya-80-90-sm.jpg" "$SEEDERS_ROOT/products/7.webp"
download "$BASE/upload/iblock/99e/wgm6y02t5wbtgllmhbyvmpjmlffquftj/shlyapnaya-korobka-polnaya-nevesomost-iz-gipsofila-belaya-korobka-srednyaya.jpg" "$SEEDERS_ROOT/products/8.webp"
download "$BASE/upload/iblock/09e/b9q2l7nh2qn2eg2twpx4ea2wmawxuw65/big-buket-garmoniya-iz-.jpg" "$SEEDERS_ROOT/products/9.webp"
download "$BASE/upload/iblock/29e/8hhmp5r14j0qbbxsk5r8abpammx1tp7n/big-buket-sofiya-iz-.jpg" "$SEEDERS_ROOT/products/10.webp"
download "$BASE/upload/iblock/07f/sr9vn90lof7s6owe8del0x5cy8gw15rm/shlyapnaya-korobka-ariel-iz-solidago-astilba-belaya.jpg" "$SEEDERS_ROOT/products/11.webp"
download "$BASE/upload/iblock/73a/21po40hbs2eay5rr5plds2ft5znzv972/shlyapnaya-korobka-ledi-iz-roza-belaya-40-50-sm-khrizantema-santini-rozovaya.jpg" "$SEEDERS_ROOT/products/12.webp"
download "$BASE/upload/iblock/837/sd2qkfe3fpoeen0c5mc9gap42osfs2d5/svyazka-sharov-nezhnee-nezhnogo-iz-shar-lateksnyy-shar-lateksnyy-khrom.jpg" "$SEEDERS_ROOT/products/13.webp"
download "$BASE/upload/iblock/963/mmtby56e4yqm3caie3c7laxvpnr379uy/kompozitsiya-v-sumochkakh-izyashchnaya-iz-.jpg" "$SEEDERS_ROOT/products/14.webp"
download "$BASE/upload/iblock/09f/wam37hep2wzjdcabzznb3bk2huxvpzvs/korzina-luchshey-na-svete-iz-roza-pionovidnaya-persikovaya-roza-pionovidnaya-sirenevaya.png" "$SEEDERS_ROOT/products/15.webp"
download "$BASE/upload/iblock/276/2xsp6scuxe66bro3aiksjzbc5255ie42/korzinka-1001-tyupan-iz-tyulpan-tsvetnoy-miks-korzina-maksimalnaya.jpg" "$SEEDERS_ROOT/products/16.webp"
download "$BASE/upload/iblock/519/p13a9x2qs5alltoveez3gyny0q6rka7w/korzina-luiza-iz-amarillis-krasnyy-roza-pionovidnaya-sirenevaya.png" "$SEEDERS_ROOT/products/17.webp"
download "$BASE/upload/iblock/963/mmtby56e4yqm3caie3c7laxvpnr379uy/kompozitsiya-v-sumochkakh-izyashchnaya-iz-.jpg" "$SEEDERS_ROOT/products/18.webp"
download "$BASE/upload/iblock/feb/czupvznjae70zywwnlttvj1ts1wcpnu8/korzina-vechnaya-lyubov-iz-roza-krasnaya-40-50-sm-roza-rozovaya-malinovaya-40-50sm.jpg" "$SEEDERS_ROOT/products/19.webp"
download "$BASE/upload/iblock/758/f9k4il4pujryu2mq94nb9bcobh8qnlpc/big-buket-nikson-iz-roza-krasnaya-40-50-sm-kolos-pshenitsy.jpg" "$SEEDERS_ROOT/products/20.webp"
download "$BASE/upload/iblock/697/zvm9repy1iq674r3ivicsjzpe9k7ju3v/0144%20(2024.05.15).jpg" "$SEEDERS_ROOT/products/21.webp"
download "$BASE/upload/iblock/416/1150ss1xo6oiytzxqeymhud9gtb837vp/E1_3_1920.jpg" "$SEEDERS_ROOT/products/22.webp"
download "$BASE/upload/iblock/345/fd928bywg3t3662aixhnnfgpj090s7sh/Подписка%20на%20ТГ_9_1920.webp" "$SEEDERS_ROOT/products/23.webp"
download "$BASE/upload/iblock/ce6/n3x55930njate2i92ajqmkirtabjtjdn/Корпоративные-подарки-на-8-марта_8_1920-min%20(1).webp" "$SEEDERS_ROOT/products/24.webp"
download "$BASE/upload/iblock/09e/b9q2l7nh2qn2eg2twpx4ea2wmawxuw65/big-buket-garmoniya-iz-.jpg" "$SEEDERS_ROOT/products/25.webp"
download "$BASE/upload/iblock/104/olpfcqs7nxb0cod94oxargtsem5fusnn/big-shlyapnaya-korobka-tiffani-iz-.jpg" "$SEEDERS_ROOT/products/26.webp"
download "$BASE/upload/iblock/29e/8hhmp5r14j0qbbxsk5r8abpammx1tp7n/big-buket-sofiya-iz-.jpg" "$SEEDERS_ROOT/products/27.webp"
download "$BASE/upload/iblock/3c5/w48gep4iu64rgdwfjkubok64th7175vq/big-buket-lui-iz-roza-kustovaya-belaya-upakovka.jpg" "$SEEDERS_ROOT/products/28.webp"
download "$BASE/upload/iblock/f61/xbo8z3q61iouvfwgod838b3zu0fdqhll/big-buket-printsessa-miya-iz-.jpg" "$SEEDERS_ROOT/products/29.webp"
download "$BASE/upload/iblock/416/1150ss1xo6oiytzxqeymhud9gtb837vp/E1_3_1920.jpg" "$SEEDERS_ROOT/products/30.webp"

echo "Done. Check file sizes (should vary):"
ls -la "$SEEDERS_ROOT/products/"*.webp 2>/dev/null | head -5
ls -la "$SEEDERS_ROOT/categories/"*.webp 2>/dev/null | head -3
