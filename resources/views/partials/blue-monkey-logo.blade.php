{{-- Blue Monkey mascot (interactive). JS: resources/js/blue-monkey-logo.js --}}
<svg id="bm-monkey" class="h-9 w-11 shrink-0 overflow-visible cursor-grab select-none touch-none" viewBox="100 -20 1320 1070" role="img" aria-label="Blue Monkey">
    <title>Blue Monkey</title>
    <defs>
        <path id="bm-head" d="M370 785C348 745 345 700 345 650C345 450 520 265 750 265C920 265 1040 330 1115 433C1160 500 1170 580 1170 640C1170 700 1165 745 1150 780C1080 925 930 1000 755 1000C575 1000 430 915 370 785Z"/>
        <path id="bm-lobe" d="M770 272C810 210 890 155 975 155C1060 155 1125 210 1125 275C1125 325 1100 355 1055 372L900 340Z"/>
        <circle id="bm-earL" cx="342" cy="610" r="189"/>
        <circle id="bm-earR" cx="1182" cy="595" r="183"/>
    </defs>
    <g id="bm-all">
        <path id="bm-back" d="M505 340C478 320 472 295 475 265C485 145 650 18 810 18C905 18 978 68 978 135C978 185 945 225 880 265Z" fill="#0274f5"/>
        <g fill="#0274f5"><use href="#bm-lobe"/><use href="#bm-earL"/><use href="#bm-earR"/><use href="#bm-head"/></g>
        <g fill="#fdead0">
            <path id="bm-inL" d="M371 516C360 512 350 511 340 511C285 511 238 560 238 617C238 675 290 722 350 721C340 650 345 580 371 516Z"/>
            <path id="bm-inR" d="M1143 500C1155 494 1170 491 1183 491C1238 491 1282 540 1282 600C1282 662 1232 712 1167 712C1175 640 1165 565 1143 500Z"/>
        </g>
        <g id="bm-face">
            <path fill="#fdead0" d="M417 665C417 540 515 433 640 433C690 433 735 455 764 490C795 450 840 425 895 425C1010 425 1103 535 1103 660C1103 820 950 943 755 943C565 943 417 820 417 665Z"/>
            <g id="bm-feat">
                <g id="bm-eyeL"><ellipse cx="607" cy="664" rx="62" ry="79" fill="#662a10"/><circle cx="595" cy="626" r="21" fill="#fff"/></g>
                <g id="bm-eyeR"><ellipse cx="922" cy="652" rx="63" ry="80" fill="#662a10"/><circle cx="905" cy="615" r="21" fill="#fff"/></g>
                <g id="bm-happy" fill="none" stroke="#662a10" stroke-width="34" stroke-linecap="round" style="display:none"><path d="M550 680Q607 610 664 680"/><path d="M865 668Q922 598 979 668"/></g>
                <path id="bm-mouth" d="M705 762C735 806 800 806 828 757" fill="none" stroke="#662a10" stroke-width="34" stroke-linecap="round"/>
                <g id="bm-dizzy" fill="none" stroke="#662a10" stroke-width="16" stroke-linecap="round" style="display:none"><path id="bm-spL"/><path id="bm-spR"/></g>
                <path id="bm-brows" d="M540 540L668 588M992 528L862 578" stroke="#662a10" stroke-width="34" stroke-linecap="round" style="display:none"/>
            </g>
        </g>
    </g>
    <g id="bm-stars" fill="#ffc400" style="display:none"></g>
    <path id="bm-anger" d="M-55 -18Q-18 -18 -18 -55M18 -55Q18 -18 55 -18M55 18Q18 18 18 55M-18 55Q-18 18 -55 18" transform="translate(1220 230)" fill="none" stroke="#e8262b" stroke-width="22" stroke-linecap="round" style="display:none"/>
</svg>
