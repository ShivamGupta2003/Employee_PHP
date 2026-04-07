document.addEventListener("click", function (e) {
    if (e.target.classList.contains("ques")) {
        let tar = e.target.nextElementSibling;
        let ins = document.querySelectorAll(".ans");
        for (let i = 0; i < ins.length; i++) {
            if (ins[i] != tar) {
                ins[i].style.display = "none";
            }
        }

        tar.style.display = tar.style.display == "none" ? "block" : "none";
    }
});

document.addEventListener("click", function (e) {
    if (e.target.classList.contains("quesi")) {
        let tar = e.target.nextElementSibling;
        let ins = document.querySelectorAll(".ansi");
        for (let i = 0; i < ins.length; i++) {
            if (ins[i] != tar) {
                ins[i].style.display = "none";
            }
        }

        tar.style.display = tar.style.display == "none" ? "block" : "none";
    }
});

document.getElementById("pro").addEventListener("click", function (e) {
    let newi = document.createElement("div");

    newi.innerHTML = `
            <div class="item">
                <button class="quesi"> hey</button>
                <div class="ansi"> <div class="item">
                <button class="ques"> Question</button>
                <div class="ans">ans</div>
            </div>
            </div>
            </div>
           
            `;
    let main = document.getElementById("main");

    main.appendChild(newi);
});
