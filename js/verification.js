function OTPinput() {
    const input = document.querySelectorAll('.input_group > *[class]');
    console.log(input);
    for (let i = 0; i < input.length; i++) {
        input[i].addEventListener('keydown', function (event) {
            if (event.keyCode === 8) {
                input[i].value = '';
                if (i !== 0)
                    input[i - 1].focus();
                event.preventDefault();
            }

            if (i == input.length - 1 && input[i].value !== '') {
                return true;
            }
            else if (event.keyCode > 47 && event.keyCode < 58) {
                //keycode 47 to 58 denotes 0 to 9 digit to input
                input[i].value = event.key;
                if (i !== input.length - 1)
                    input[i + 1].focus();
                event.preventDefault();
                console.log(Event.key);
            }
            else if (event.keyCode > 64 && event.keyCode < 91) {
                console.log(event.key)
                event.preventDefault();
            }
        })
    }

}
OTPinput();