<?php
/* Hand-drawn South Florida flora & fauna, as an inline SVG sprite.
 * Use icon('name', 'class') to place one; colour with CSS `color`. */

const THEME_ICONS = [
    'accountability' => 'gator',
    'climate'        => 'sun',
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
    <path d="M42 99 C34 104 26 110 18 118" stroke-width="2.2"/>
    <path d="M118 99 C126 104 134 110 142 118" stroke-width="2.2"/>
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

  <symbol id="i-sun" viewBox="0 0 64 64">
    <circle cx="32" cy="32" r="12" fill="currentColor"/>
    <g stroke="currentColor" stroke-width="4" stroke-linecap="round">
      <path d="M32 4 V11"/><path d="M32 53 V60"/><path d="M4 32 H11"/><path d="M53 32 H60"/>
      <path d="M12 12 L17 17"/><path d="M47 47 L52 52"/><path d="M52 12 L47 17"/><path d="M17 47 L12 52"/>
    </g>
  </symbol>

  <symbol id="i-gator" viewBox="1 15 63 31">
    <g fill="currentColor">
      <!-- body + upper jaw -->
      <path d="M2 27.5 C2 26 4 25.4 7 25.4 L17 24.8 C20 24.3 22 22.4 24 21 L27.5 20.3 L30.5 22.4 C39 21.4 49 23 56 26.5 C60 28.5 63 30.5 63.6 32.2 C57 31.8 51 33 45 35.5 C37 38.5 28 38.6 22 37 L21 32 L3 29.6 C2.2 29.2 2 28.4 2 27.5 Z"/>
      <!-- lower jaw -->
      <path d="M21 32 L22.5 37 C17 38.6 11 39.4 6.5 39.2 C4.4 39.1 3.6 37.9 4.6 37 Z"/>
      <!-- spiky back -->
      <path d="M31 22.6 L33.5 18.2 L35.5 22.4 Z M37 22.6 L39.5 18.4 L41.5 22.9 Z M43 23.3 L45.5 19.4 L47.6 23.9 Z M49 24.6 L51.4 21 L53.4 25.6 Z M54.6 26.2 L56.6 23.2 L58.2 27.6 Z"/>
      <!-- clawed legs -->
      <path d="M23.5 36.4 L20.5 42.6 L22.3 41.9 L23.4 43.4 L24.8 42 L26.6 43 L28.4 37.4 Z"/>
      <path d="M41 36.2 L39 42.6 L40.8 41.9 L42 43.4 L43.3 42 L45.2 43 L46.4 35.4 Z"/>
      <circle cx="4.2" cy="25.4" r="1.2"/>
    </g>
    <!-- open mouth and teeth -->
    <path d="M3 29.6 L21 32 L4.6 37 Z" fill="#20302c"/>
    <g fill="#fff">
      <path d="M3.6 29.7 L5.8 30 L4.6 34.4 Z"/>
      <path d="M7.4 30.2 L9 30.4 L8.1 32.1 Z M10.6 30.6 L12.2 30.85 L11.3 32.4 Z M13.8 31.05 L15.4 31.25 L14.5 32.6 Z M17 31.45 L18.4 31.65 L17.6 32.7 Z"/>
      <path d="M6.4 36.4 L8.2 35.9 L7.1 33.5 Z M9.8 35.4 L11.6 34.9 L10.5 32.7 Z M13.2 34.4 L15 33.9 L14 32.2 Z M16.6 33.4 L18.2 32.9 L17.3 31.9 Z"/>
    </g>
    <!-- mean eye -->
    <circle cx="26.6" cy="22.6" r="1.6" fill="#ffd166"/>
    <ellipse cx="26.6" cy="22.6" rx=".45" ry="1.3" fill="#20302c"/>
    <path d="M24.2 21 L29.2 22" stroke="#20302c" stroke-width="1.1" stroke-linecap="round"/>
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
