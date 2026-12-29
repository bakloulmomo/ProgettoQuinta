// filtra le vie per città

const selectCitta = document.getElementById("citta");
const selectVia = document.getElementById("via");

if (selectCitta && selectVia) {
    // salvo tutte le vie
    const tutteLeVie = Array.from(selectVia.options).slice(1);

    function aggiornaVie() {
        const cittaScelta = selectCitta.value;
        const viaScelta = selectVia.value;

        // rimetto solo le vie della città
        selectVia.length = 1;
        tutteLeVie.forEach(function (opzione) {
            if (cittaScelta === "" || opzione.dataset.citta === cittaScelta) {
                selectVia.add(opzione);
            }
        });

        // via non valida: torna a "Scegli"
        selectVia.value = viaScelta;
        if (selectVia.value !== viaScelta) {
            selectVia.value = "";
        }
    }

    selectCitta.addEventListener("change", aggiornaVie);
    aggiornaVie();  // filtro anche all'apertura
}
