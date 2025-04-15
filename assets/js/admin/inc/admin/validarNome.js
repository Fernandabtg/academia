(function ($) {
    var TOKENS_INICIAIS_VALIDOS = ["D", "I", "O", "U", "Y"];
    var TOKENS_FINAIS_VALIDOS = ["I", "O", "U", "Y"];
    var TOKENS_INTERMEDIARIOS_VALIDOS = ["E", "Y"];
    var PATTERNS_CARACTERES_VALIDOS = [
        /[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]*/g,
        /[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]+'{1}[a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ]+/g,
    ];
    var PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES =
        "(A{3}|B{3}|C{3}|D{3}|E{3}|F{3}|G{3}|H{3}|I{3}|J{3}|K{3}|L{3}|M{3}|Ã{2}|Á{2}|À{2}|Â{2}|Ä{2}|É{2}|È{2}|Ê{2}|Ë{2}|Í{2}|Ó{2}|Õ{2}|Ô{2}|Ö{2}|Ü{2}|Ñ{2}|Ç{2}" +
        "|N{3}|O{3}|P{3}|Q{3}|R{3}|S{3}|T{3}|U{3}|V{3}|X{3}|W{3}|Y{3}|'{2}|" +
        "Z{3})([\\x00-\\x7F]*)";

    function isNomeValido(nome) {
        nome = nome.replace(/[\\s]{3,}/g, " ");
        nome = nome.replace(
            /[^a-zA-ZãÃáÁàÀâÂäÄéÉèÈêÊëËíÍóÓõÕôÔöÖüÜúÚñÑçÇ ']*/g,
            ""
        );
        nome = nome.toUpperCase().trim();
        var fullName = [];

        var tokens = nome.split(" ");
        if (tokens.length <= 1) {
            return { valid: false, name: nome };
        }
        for (var i = 0; i < tokens.length; i++) {
            tokens[i] = tokens[i].toUpperCase().trim();
        }
        for (var i = 0; i < tokens.length; i++) {
            if(tokens[i] == ""){
                return { valid: false, name: " " };
            }
            if (tokens[i].length == 1) {
                if (
                    i == 0 &&
                    binarySearch(TOKENS_INICIAIS_VALIDOS, tokens[i]) == false
                ) {
                    return { valid: false, name: nome };
                } else if (
                    i == tokens.length - 1 &&
                    binarySearch(TOKENS_FINAIS_VALIDOS, tokens[i]) == false
                ) {
                    return { valid: false, name: nome };
                } else if (
                    i == 1 ||
                    (i > 1 &&
                        i < tokens.length - 1 &&
                        !(
                            binarySearch(
                                TOKENS_INTERMEDIARIOS_VALIDOS,
                                tokens[i]
                            ) != false
                        ))
                ) {
                    return { valid: false, name: nome };
                }
            }

            var tokenValido = isTokenValido(tokens[i]);

            if (!tokenValido) {
                return { valid: false, name: nome };
            }

            fullName.push(tokens[i]);
        }

        return { valid: true, name: fullName.join(" ") };
    }

    function binarySearch(arr, x) {
        var start = 0,
            end = arr.length - 1;

        // Iterate while start not meets end
        while (start <= end) {
            // Find the mid index
            var mid = Math.floor((start + end) / 2);

            // If element is present at mid, return True
            if (arr[mid] === x) return true;
            // Else look in left or right half accordingly
            // else if (arr[mid] < x)
            else if (arr[mid].localeCompare(x) === -1) start = mid + 1;
            else end = mid - 1;
        }
        return false;
    }

    function isTokenValido(token) {
        if (token === null) {
            return null;
        }

        var matchesPattern1 = token.match(PATTERNS_CARACTERES_VALIDOS[0]);
        var matchesPattern2 = token.match(PATTERNS_CARACTERES_VALIDOS[1]);

        //CHECA CARACTERES PERMITIDOS
        if (
            (matchesPattern1 != null && matchesPattern1[0].length > 0) ||
            (matchesPattern2 != null && matchesPattern2[0].length > 0)
        ) {
            //CHECA CARACTERES NAO PERMITIDOS
            if (
                token.match(PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES) != null &&
                token.match(PATTERN_REPETICAO_3_PRIMEIROS_CARACTERES)[0]
                    .length > 0
            ) {
                return null;
            }
        } else {
            return null;
        }

        return true;
    }

    $(".validarNome").on("blur", function (event) {
        event.preventDefault();
        var nome = event.currentTarget.value;

        $(".errorname" + event.currentTarget.id).remove();

        if (nome == "" || !nome) {
            return;
        }

        var nome_valido = isNomeValido(nome);
        console.log(nome, nome_valido);

        if (nome_valido.valid) {
            event.currentTarget.value = nome_valido.name;
            $(this).parent().removeClass('form-errorname');
        }else if(nome_valido.name == " "){
            $(this)
                .parent()
                .append(
                    "<p style='color: red;margin-top: 20px;' class='errorname" +
                        event.currentTarget.id +
                        "'>Verifique o excesso de espaços.</p>"
                );
            $(this).parent().addClass('form-errorname');
        } else {
            $(this)
                .parent()
                .append(
                    "<p style='color: red;margin-top: 20px;' class='errorname" +
                        event.currentTarget.id +
                        "'>o nome '" +
                        nome_valido.name +
                        "', não é válido pelas regras da ANS. DICA: evite usar letras repetidas, números e abreviações.</p>"
                );
            $(this).parent().addClass('form-errorname');
        }
    });
})($);
