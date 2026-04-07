$(document).ready(function () {
    $(document).on("click", ".ques", function () {
        let chi = $(this).next();
        $(".ans").not(chi).hide();
        chi.toggle();
    });

    $(document).on("click", ".quess", function () {
        let chi = $(this).next();
        $(".anss").not(chi).hide();
        chi.toggle();
    });

    $("#pro").on("submit", function (e) {
        e.preventDefault();

        let divin = $(`
            <div>
                <div class="cont">
                    <button class="ques">question</button>

                    <div class="ans faq-answer" style="display:none;">
                        <div class="cont">
                            <button class="quess">question</button>
                            <div class="anss faq-answer" style="display:none;">ans</div>
                        </div>

                        <div class="cont">
                            <button class="quess">question</button>
                            <div class="anss faq-answer" style="display:none;">ans</div>
                        </div>
                    </div>
                </div>
            </div>
        `);

        $("#main").append(divin);
    });
});
