<?php
/* Hand-drawn South Florida flora & fauna, as an inline SVG sprite.
 * Use icon('name', 'class') to place one; colour with CSS `color`. */

const THEME_ICONS = [
    'accountability' => 'gator',
    'climate'        => 'sun-star',
    'technology'     => 'firefly',
    'features'       => 'turtle',
];

function icon(string $name, string $class = ''): string {
    return '<svg class="ico ' . e($class) . '" aria-hidden="true" focusable="false"><use href="#i-' . e($name) . '"/></svg>';
}

function icon_sprite(): void { ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
  </defs>

  <symbol id="i-palm" viewBox="0 0 64 64">
    <path d="M31 63 C33 48 31 38 34.5 26.5" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
    <g fill="currentColor">
      <g transform="translate(-0.5 3.2)"><path d="M35 21 C26 10 12 11 3 22 C13 16 25 16 35 23 Z"/>
      <path d="M35 21 C44 10 58 11 62 24 C54 17 44 16 35 23 Z"/>
      <path d="M35 21 C28 14 22 6 24 0 C28 8 32 14 36 20 Z"/>
      <path d="M35 21 C40 13 48 6 56 5 C50 10 42 15 36 22 Z"/></g>
      <g transform="translate(-0.3 2.4)"><path d="M35 22 C26 24 16 32 14 42 C20 33 28 27 36 23 Z"/>
      <path d="M35 22 C44 25 52 32 53 42 C48 34 42 28 35 24 Z"/></g>
      <circle cx="32" cy="25" r="2.4"/><circle cx="37" cy="26" r="2.4"/>
    </g>
  </symbol>


  <symbol id="i-heron" viewBox="-16 0 416 230">
    <path d="M222 136 C244 162 276 188 322 206 C310 194 305 186 302 178 C292 176 284 170 279 164 C268 158 257 151 250 144 Z" fill="#5d7186"/>
    <path d="M322 206 C310 194 305 186 302 178 C296 177 291 175 287 172 C296 186 308 198 322 206 Z" fill="#2f3e4e"/>
    <g stroke="#8a7a4a" stroke-width="3.4" stroke-linecap="round" fill="none"><path d="M262 134 L378 146"/><path d="M258 140 L374 156"/><path d="M378 146 l10 -5 M378 146 l11 1 M374 156 l10 -2 M374 156 l10 5"/></g>
    <path d="M268 126 C280 128 276 140 262 142 C256 140 256 130 268 126 Z" fill="#a0563a"/>
    <path d="M160 124 C178 108 230 104 274 116 C292 122 298 131 290 138 C260 150 196 152 166 141 C154 137 152 130 160 124 Z" fill="#8ea4b8"/>
    <path d="M276 119 C292 116 304 118 310 124 C302 130 290 133 280 133 Z" fill="#6f869b"/>
    <path d="M196 120 C208 80 248 42 324 8 C320 26 310 40 300 50 C308 51 314 54 318 58 C303 66 290 73 281 79 C288 81 293 85 295 89 C282 95 272 101 266 107 C271 111 274 115 274 120 Z" fill="#7f97ad"/>
    <path d="M324 8 C320 26 310 40 300 50 C308 51 314 54 318 58 C303 66 290 73 281 79 C288 81 293 85 295 89 C286 93 279 97 273 101 C282 66 300 34 324 8 Z" fill="#2f3e4e"/>
    <path d="M202 116 C210 98 224 82 242 68" fill="none" stroke="#c9d3dc" stroke-width="6" stroke-linecap="round"/>
    <g fill="none" stroke="#5d7186" stroke-width="1.6" stroke-linecap="round" opacity=".7"><path d="M238 96 C252 88 264 82 276 76"/><path d="M230 108 C246 101 258 96 270 91"/></g>
    <path d="M168 128 C148 130 136 116 142 102 C146 93 138 86 126 90" fill="none" stroke="#c9d3dc" stroke-width="15" stroke-linecap="round"/>
    <path d="M150 128 C144 122 141 114 143 106" fill="none" stroke="#a0563a" stroke-width="2" stroke-linecap="round" opacity=".6"/>
        <g transform="translate(62 96) rotate(30)"><rect width="48" height="32" rx="3" fill="#fff" stroke="#12302b" stroke-width="2.2"/><path d="M1.5 1.5 L24 18 L46.5 1.5" fill="none" stroke="#12302b" stroke-width="2.2" stroke-linejoin="round"/><circle cx="24" cy="18" r="4.6" fill="#ff6b8b"/></g>
    <path d="M112 85 L34 98.5 L112 94.5 Z" fill="#e0b23a"/>
    <path d="M112 94.5 L34 98.5 L112 101 Z" fill="#c99a2a"/>
    <ellipse cx="120" cy="94" rx="15" ry="11.5" fill="#f4f1ea"/>
    <path d="M108 87 C118 83 132 83 142 88 C152 92 160 98 166 104 C154 99 144 96 136 94 C126 92 116 91 108 91 Z" fill="#1f2a33"/>
    <circle cx="113" cy="93" r="2.8" fill="#f2c230"/><circle cx="113" cy="93" r="1.3" fill="#12302b"/>
  </symbol>
  <symbol id="i-flamingo" viewBox="0 0 64 64">
    <g fill="currentColor">
      <path d="M22 30 C24 22 36 20 46 22 C54 23 60 20 62 16 C62 24 56 32 46 35 C36 38 22 38 22 30 Z"/>
      <path d="M27 28 C16 26 13 17 17 11.5 C18.5 9.5 20 9 21 9" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
      <circle cx="21.5" cy="8.6" r="4.3"/>
      <path d="M24.5 5.6 C27.5 5.4 30.4 6.4 31.6 8.8 C32.4 10.6 32 12.8 30.8 14.6 C30.4 12.6 29.4 11.4 27.6 11 C26.2 10.8 25 11.2 24.2 11.8 Z"/>
    </g>
    <path d="M30.4 7.4 C31.8 8.6 32.4 10.4 32 12 C31.7 13 31.3 13.9 30.8 14.6 C30.4 12.7 29.6 11.7 28.4 11.2 C29.4 10.2 30.1 8.9 30.4 7.4 Z" fill="#20302c"/>
    <circle cx="22.6" cy="7.6" r=".95" fill="#20302c"/>
    <g stroke="currentColor" stroke-width="1.6" stroke-linecap="round" fill="none">
      <path d="M38 36 V62"/><path d="M40 36 L46 47 L38 50"/>
    </g>
    <path d="M34 25 C38 28 44 28 48 26" fill="none" stroke="#fff" stroke-opacity=".45" stroke-width="1.6" stroke-linecap="round"/>
  </symbol>

  <symbol id="i-manatee" viewBox="1 16 63 34">
    <g fill="currentColor">
      <ellipse cx="28" cy="32" rx="22" ry="12"/>
      <circle cx="54" cy="32" r="9"/>
      <ellipse cx="9" cy="34" rx="7" ry="7"/>
      <ellipse cx="22" cy="44" rx="6" ry="2.6" transform="rotate(30 22 44)"/>
    </g>
    <circle cx="12" cy="29" r="1.4" fill="#20302c"/>
    <g fill="#20302c" opacity=".5"><circle cx="5" cy="35" r=".7"/><circle cx="7" cy="37" r=".7"/><circle cx="4" cy="38" r=".7"/></g>
  </symbol>

  <symbol id="i-turtle" viewBox="0 0 64 64">
    <g fill="currentColor">
      <circle cx="32" cy="12" r="5.5"/>
      <ellipse cx="18" cy="24" rx="10" ry="4" transform="rotate(-35 18 24)"/>
      <ellipse cx="46" cy="24" rx="10" ry="4" transform="rotate(35 46 24)"/>
      <ellipse cx="22" cy="49" rx="6" ry="3" transform="rotate(40 22 49)"/>
      <ellipse cx="42" cy="49" rx="6" ry="3" transform="rotate(-40 42 49)"/>
      <ellipse cx="32" cy="35" rx="14" ry="17"/>
    </g>
    <path d="M32 24 L39 29 L37 38 L27 38 L25 29 Z M32 24 V19 M39 29 L45 26 M37 38 L42 45 M27 38 L22 45 M25 29 L19 26" fill="none" stroke="#fff" stroke-opacity=".45" stroke-width="1.6" stroke-linejoin="round"/>
  </symbol>

  
  <symbol id="i-hurricane" viewBox="0 0 64 64">
    <g fill="currentColor">
      <path fill-rule="evenodd" d="M21 32 A11 11 0 1 0 43 32 A11 11 0 1 0 21 32 Z M28 32 A4 4 0 1 0 36 32 A4 4 0 1 0 28 32 Z"/>
      <path d="M26 23 C24 12 34 4 48 4 C40 8 36 14 38 22 Z"/>
      <path d="M38 41 C40 52 30 60 16 60 C24 56 28 50 26 42 Z"/>
    </g>
  </symbol>

  <symbol id="i-mangrove" viewBox="-4 -10 168 140">
  <g fill="#2f7d45">
    <circle cx="44" cy="44" r="22"/><circle cx="80" cy="30" r="26"/><circle cx="118" cy="42" r="23"/>
    <circle cx="28" cy="62" r="14"/><circle cx="134" cy="62" r="14"/>
  </g>
  <defs><radialGradient id="mangrove-root-fade-g" cx=".5" cy=".5" r=".5"><stop offset=".55" stop-color="#000"/><stop offset="1" stop-color="#fff"/></radialGradient><mask id="mangrove-root-fade" maskUnits="userSpaceOnUse" x="-4" y="-10" width="168" height="140"><rect x="-4" y="-10" width="168" height="140" fill="#fff"/><ellipse cx="80" cy="117" rx="80" ry="11" fill="url(#mangrove-root-fade-g)"/></mask></defs>
  <g fill="none" stroke="#7a4b2f" stroke-linecap="round" mask="url(#mangrove-root-fade)">
    <path d="M80 92 C79 80 80 70 80 58" stroke-width="7"/>
    <path d="M80 70 C70 64 58 60 46 58" stroke-width="4"/>
    <path d="M80 66 C92 60 104 58 116 58" stroke-width="4"/>
    <path d="M80 62 C78 54 74 48 68 44" stroke-width="3"/>
    <path d="M52 59 C48 76 46 96 44 118" stroke-width="2.2"/>
    <path d="M110 58 C114 76 116 96 118 118" stroke-width="2.2"/>
    <path d="M64 61 C62 80 62 100 62 118" stroke-width="1.8"/>
    <path d="M80 84 C64 84 46 92 30 118" stroke-width="3.4"/>
    <path d="M80 84 C96 84 114 92 130 118" stroke-width="3.4"/>
    <path d="M80 88 C68 92 58 102 52 118" stroke-width="3"/>
    <path d="M80 88 C92 92 102 102 108 118" stroke-width="3"/>
    <path d="M80 90 C76 98 72 108 71 118" stroke-width="2.8"/>
    <path d="M80 90 C84 98 88 108 89 118" stroke-width="2.8"/>
    <path d="M49.9 94.8 C42 100.9 30 108 18 118" stroke-width="2.2"/>
    <path d="M110.1 94.8 C118 100.9 130 108 142 118" stroke-width="2.2"/>
  </g>
  <g fill="#3e9a4f">
    <circle cx="58" cy="50" r="20"/><circle cx="98" cy="46" r="22"/><circle cx="78" cy="58" r="16"/>
    <circle cx="36" cy="54" r="13"/><circle cx="124" cy="54" r="13"/>
  </g>
  <g fill="#5cb85f">
    <ellipse cx="54" cy="40" rx="5" ry="2.4" transform="rotate(-30 54 40)"/>
    <ellipse cx="64" cy="46" rx="5" ry="2.4" transform="rotate(20 64 46)"/>
    <ellipse cx="92" cy="36" rx="5" ry="2.4" transform="rotate(-20 92 36)"/>
    <ellipse cx="104" cy="44" rx="5" ry="2.4" transform="rotate(30 104 44)"/>
    <ellipse cx="78" cy="22" rx="5" ry="2.4" transform="rotate(-10 78 22)"/>
    <ellipse cx="120" cy="50" rx="4.4" ry="2.2" transform="rotate(25 120 50)"/>
    <ellipse cx="38" cy="50" rx="4.4" ry="2.2" transform="rotate(-25 38 50)"/>
    <ellipse cx="80" cy="54" rx="4.4" ry="2.2" transform="rotate(10 80 54)"/>
    <ellipse cx="65" cy="15" rx="4.6" ry="2.2" transform="rotate(-35 65 15)"/>
    <ellipse cx="96" cy="17" rx="4.6" ry="2.2" transform="rotate(30 96 17)"/>
    <ellipse cx="32" cy="36" rx="4.4" ry="2.2" transform="rotate(-40 32 36)"/>
    <ellipse cx="128" cy="31" rx="4.4" ry="2.2" transform="rotate(35 128 31)"/>
  </g>
  <ellipse cx="80" cy="117" rx="80" ry="11" fill="#bfeee6" fill-opacity=".9"/>
  <g fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round">
    <path d="M26 118 H40"/><path d="M70 123 H90"/><path d="M112 117 H124"/>
  </g>
</symbol>

  <symbol id="i-hero-sun" viewBox="0 0 100 100">
    <path d="M75.5 45.0 L97.0 50.0 L75.5 55.0ZM74.6 58.5 L90.7 73.5 L69.6 67.1ZM67.1 69.6 L73.5 90.7 L58.5 74.6ZM55.0 75.5 L50.0 97.0 L45.0 75.5ZM41.5 74.6 L26.5 90.7 L32.9 69.6ZM30.4 67.1 L9.3 73.5 L25.4 58.5ZM24.5 55.0 L3.0 50.0 L24.5 45.0ZM25.4 41.5 L9.3 26.5 L30.4 32.9ZM32.9 30.4 L26.5 9.3 L41.5 25.4ZM45.0 24.5 L50.0 3.0 L55.0 24.5ZM58.5 25.4 L73.5 9.3 L67.1 30.4ZM69.6 32.9 L90.7 26.5 L74.6 41.5Z" fill="#ffc85a" stroke="#ffc85a" stroke-width="2" stroke-linejoin="round"/>
    <circle cx="50" cy="50" r="28" fill="#ffb43b"/>
  </symbol>

  <symbol id="i-sun-star" viewBox="0 0 64 64">
    <path d="M32.0 2.0 L36.4 15.6 L47.0 6.0 L44.0 20.0 L58.0 17.0 L48.4 27.6 L62.0 32.0 L48.4 36.4 L58.0 47.0 L44.0 44.0 L47.0 58.0 L36.4 48.4 L32.0 62.0 L27.6 48.4 L17.0 58.0 L20.0 44.0 L6.0 47.0 L15.6 36.4 L2.0 32.0 L15.6 27.6 L6.0 17.0 L20.0 20.0 L17.0 6.0 L27.6 15.6Z" fill="currentColor" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
    <circle cx="32" cy="32" r="15.4" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2"/>
  </symbol>

  <symbol id="i-sun" viewBox="0 0 64 64">
    <circle cx="32" cy="32" r="12" fill="currentColor"/>
    <g stroke="currentColor" stroke-width="4" stroke-linecap="round">
      <path d="M32 4 V11"/><path d="M32 53 V60"/><path d="M4 32 H11"/><path d="M53 32 H60"/>
      <path d="M12 12 L17 17"/><path d="M47 47 L52 52"/><path d="M52 12 L47 17"/><path d="M17 47 L12 52"/>
    </g>
  </symbol>

  <symbol id="i-gator" viewBox="0 0 65 38">
    <g fill="currentColor">
      <path d="M36 5 C30 2.6 18 2.2 10 4.4 C4.6 6 2 10.4 2.2 15 C2.4 18 2 21 3 23.6 C3.6 25.8 6 27 10 27.4 C16 28.2 24 28.4 30 28.2 C35 28 39 27 42 25.8  C47 27.4 54 27.8 61.6 27.6 C62.8 27.4 63 26.4 62.2 25.8 C56 24.6 49 22.8 44.6 21 C50 17.6 56 14 62 12.4 C63.2 12 63.6 9.6 62.4 8.6 C57 9.4 50 11.6 46.6 12.4 C45.4 11.2 42.6 11 41.6 12.6 C34 15.1 24 14.1 17.2 14.2 C13 13 9.2 11.4 10.4 9 C12.4 7.4 20 7 26 6.8 C30 6.6 33.6 6.2 36 5 Z"/>
      <path d="M36.6 5.7 L37.2 3.3 L35.1 5.1 Z M34.3 4.8 L34.6 2.4 L32.7 4.4 Z M31.6 4.2 L31.7 1.7 L30.0 3.9 Z M28.5 3.7 L28.5 1.3 L26.9 3.5 Z M25.2 3.4 L25.0 1.0 L23.6 3.4 Z M21.9 3.4 L21.5 1.0 L20.3 3.4 Z M18.5 3.5 L18.0 1.1 L16.9 3.6 Z M15.2 3.8 L14.5 1.5 L13.6 4.0 Z M12.1 4.3 L11.3 2.0 L10.5 4.7 Z M9.4 5.0 L8.1 3.4 L7.9 5.7 Z M6.4 6.6 L4.7 5.4 L5.2 7.7 Z M4.3 8.8 L2.3 8.3 L3.5 10.2 Z M3.0 11.6 L0.9 11.7 L2.6 13.1 Z M38.9 13.7 L37.9 12.5 L37.3 14.0 Z M34.5 14.4 L33.5 13.1 L32.9 14.6 Z M29.9 14.7 L29.1 13.3 L28.3 14.7 Z M25.4 14.7 L24.7 13.3 L23.8 14.7 Z M21.3 14.6 L20.5 13.2 L19.7 14.6 Z M48.9 17.9 L50.5 19.4 L49.9 17.3 Z M51.7 16.3 L53.2 17.9 L52.7 15.8 Z M54.6 14.8 L56.0 16.5 L55.6 14.3 Z M57.5 13.5 L58.8 15.3 L58.5 13.1 Z M60.5 12.4 L61.6 14.3 L61.5 12.1 Z M61.5 26.1 L61.4 24.1 L60.5 25.9 Z M58.0 25.3 L57.9 23.3 L56.9 25.1 Z M54.4 24.5 L54.3 22.5 L53.3 24.2 Z M51.0 23.6 L51.0 21.6 L49.9 23.2 Z"/>
      <path d="M8.4 26.2 C8.8 30 10.4 31.8 12.6 33 C12.8 34.4 13.4 35.2 14.4 35.6 L16.4 35.6 L16.6 37 L17.8 35.8 L19.2 36.8 L19.6 35.4 L21.2 35.6 L20.4 34.2 C19 33.6 17.6 33.4 16.6 32.8 C18 31.8 19.6 30.6 20.4 28.8 C20.6 27.8 20.4 27 20 26.6 Z"/>
      <path d="M32 26 C30 28 29 30.4 29.6 32.6 C30.2 34.2 31.4 35.4 33 35.6 L34.8 35.6 L35 37 L36.2 35.8 L37.6 36.8 L38 35.4 L39.6 35.6 L38.8 34.2 C37.6 33.6 35.8 33.4 34.4 32.8 C34 31.6 34.6 30 36.6 28.4 L36.4 26.6 Z"/>
      <path d="M40 25 C38.2 27.4 37.4 29.6 37.8 31.8 C38.4 33.4 39.6 34.6 41.2 34.8 L43 34.8 L43.2 36.2 L44.4 35 L45.8 36 L46.2 34.6 L47.8 34.8 L47 33.4 C45.8 32.8 44 32.6 42.6 32 C42.2 30.8 42.8 29.2 44.6 27.6 L44 25.6 Z"/>
    </g>
    <circle cx="44" cy="13.6" r="1.3" fill="#ffd166"/>
    <ellipse cx="44" cy="13.6" rx=".38" ry="1.05" fill="#20302c"/>
  </symbol>

  <symbol id="i-gator-mud" viewBox="0 4 200 53">
    <path d="M6 48.6 C5.6 46.4 7.4 44.2 10.4 44 C12.6 43.9 13.6 45 15.4 45.2 C22 44.6 30 43.8 39 42.6 C40.4 39.6 45.4 38.6 48 40.4 C52 41.2 56 41 60 40 C80 33.6 118 31.6 150 37 C160 35 170 29 172 21 C173 15.4 169.4 12 161 11.6 C168 6.6 179 8.6 182.4 17 C185 25 182 35 174 43 C172 46 166 49 160 53 L8 53 Z" fill="#5a9e86"/>
    <path d="M58.6 41.0 Q59.3 37.9 61.7 40.0 Z M62.7 39.7 Q63.5 36.7 65.8 38.9 Z M67.2 38.6 Q68.1 35.6 70.3 37.9 Z M72.0 37.6 Q73.1 34.6 75.2 37.0 Z M77.2 36.7 Q78.4 33.8 80.4 36.2 Z M82.7 35.9 Q84.0 33.1 85.9 35.6 Z M88.5 35.3 Q89.8 32.5 91.6 35.1 Z M94.4 34.9 Q95.9 32.1 97.6 34.7 Z M100.6 34.6 Q102.1 31.8 103.8 34.5 Z M106.9 34.4 Q108.5 31.7 110.1 34.4 Z M113.3 34.4 Q114.9 31.7 116.5 34.4 Z M119.7 34.5 Q121.5 31.9 122.9 34.7 Z M126.2 34.8 Q128.0 32.3 129.4 35.1 Z M132.7 35.3 Q134.5 32.8 135.9 35.6 Z M139.1 36.0 Q141.0 33.5 142.3 36.4 Z M145.4 36.8 Q147.4 34.4 148.6 37.3 Z M151.8 37.1 Q152.4 34.2 154.5 36.4 Z M158.4 34.9 Q158.5 31.9 161.0 33.7 Z M164.4 31.7 Q163.8 28.7 166.6 29.9 Z M169.1 27.5 Q167.8 24.8 170.8 25.2 Z M172.1 22.5 Q169.9 20.4 172.8 19.8 Z M172.3 22.3 Q170.0 20.7 172.7 19.9 Z M172.7 18.0 Q169.9 17.6 171.9 15.7 Z M170.9 14.4 Q168.4 15.6 169.0 12.9 Z M166.7 12.0 Q165.0 14.1 164.4 11.4 Z" fill="#3e7f6b"/>
    <path d="M174 43 C182 35 185 25 182.4 17 C180.6 11 175 8.2 168 8.4 C174.6 11 177.8 16 177.6 23 C177.4 31 172 39 164 49 L170 50 Z" fill="#3e7f6b"/>
    <path d="M66 49 C67 44.6 72 43.4 76 44.6 C79 45.6 80.4 47.4 80.6 49 Z M128 49 C129 44.2 135 43 139.4 44.4 C142.4 45.4 143.6 47.4 143.6 49 Z" fill="#3e7f6b"/>
    <path d="M60 41.8 C82 37 118 35 146 39.8" fill="none" stroke="#3e7f6b" stroke-width="1" stroke-linecap="round" stroke-dasharray="0 3.4"/>
    <path d="M12.2 47.1 L13.0 49.2 L13.8 47.1 Z M16.8 46.9 L17.5 49.0 L18.2 46.9 Z M21.2 46.7 L22.0 48.8 L22.8 46.7 Z M25.8 46.5 L26.5 48.6 L27.2 46.5 Z M30.2 46.3 L31.0 48.4 L31.8 46.3 Z M34.8 46.1 L35.5 48.2 L36.2 46.1 Z M39.2 45.9 L40.0 48.0 L40.8 45.9 Z" fill="#fff"/>
    <path d="M10 47.4 C20 47 31 46.4 42 46 C44 45.9 45.4 45.2 46.2 44.2" fill="none" stroke="#2f6555" stroke-width=".8" stroke-linecap="round"/>
    <circle cx="10.8" cy="45.4" r=".7" fill="#20302c"/>
    <circle cx="43.6" cy="41.3" r="1.7" fill="#ffd166"/>
    <ellipse cx="43.6" cy="41.3" rx=".45" ry="1.35" fill="#20302c"/>
    <path d="M49.4 41.6 C50.4 41.4 51.4 41.5 52.2 41.9" fill="none" stroke="#2f6555" stroke-width=".8" stroke-linecap="round"/>
    <path d="M0 50.4 C14 48.4 26 49.6 40 48.6 C56 47.6 70 49.2 88 48.2 C108 47.2 124 48.8 144 48 C162 47.4 178 48.6 200 50 C200 53.4 192 55.6 176 55.8 L24 55.8 C8 55.6 0 53.6 0 50.4 Z" fill="#b98a5c"/>
    <g fill="none" stroke="#d9b080" stroke-width="1.1" stroke-linecap="round">
      <path d="M16 52.4 H40 M60 53.2 H92 M118 52.2 H150 M168 53.4 H186"/>
    </g>
  </symbol>

  <symbol id="i-firefly" viewBox="0 0 64 64">
    <circle cx="42" cy="44" r="18" fill="#ffd166" fill-opacity=".45"/>
    <ellipse cx="40" cy="24" rx="16" ry="7.5" transform="rotate(-25 40 24)" fill="currentColor" fill-opacity=".4"/>
    <ellipse cx="22" cy="40" rx="16" ry="7.5" transform="rotate(-65 22 40)" fill="currentColor" fill-opacity=".4"/>
    <ellipse cx="41" cy="43" rx="10" ry="13" transform="rotate(-45 41 43)" fill="#ffc233"/>
    <ellipse cx="28" cy="30" rx="9" ry="11" transform="rotate(-45 28 30)" fill="currentColor"/>
    <circle cx="18" cy="19" r="6.5" fill="currentColor"/>
    <g fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
      <path d="M15 14 C12 8 8 5 3 5"/><path d="M19 13 C20 7 18 3 14 1"/>
    </g>
  </symbol>

  <symbol id="i-bolt" viewBox="0 0 64 64">
    <path d="M37 3 L13 37 H29 L25 61 L51 25 H35 Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
  </symbol>
</svg>
<?php }

function wave(string $class = ''): string {
    return '<svg class="wave ' . e($class) . '" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30 C120 6 240 6 360 30 S600 54 720 30 S960 6 1080 30 S1320 54 1440 30 V60 H0 Z" fill="currentColor"/></svg>';
}
