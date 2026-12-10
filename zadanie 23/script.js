function dodaj() {
    let zadanie = document.getElementById('zadanie').value.trim(); // usuń spacje z początku/końca
    if (!zadanie) {
        alert("Wpisz treść zadania!");
        return;
    }
    let lista = document.getElementById('lista');
    let element = document.createElement("li");
    let span = document.createElement("span");
    let usun = document.createElement("button");
    span.textContent = zadanie; // tekst w spanie
    usun.textContent = "usuń";
    element.appendChild(span);
    element.appendChild(usun);
    lista.appendChild(element);
    usun.addEventListener('click', function(){
        lista.removeChild(element)
    })
    document.getElementById('zadanie').value = "";
    span.addEventListener('click', function(){
        span.classList.toggle("przekresl");
    })
}