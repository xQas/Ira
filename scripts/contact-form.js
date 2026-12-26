(function(){
    const form = document.getElementById('contact-form');
    const submitBtn = document.getElementById('contact-submit');
    const msgContainer = document.getElementById('form-message-container');

    function showMessage(type, text, timeout = 6000){
        msgContainer.innerHTML = '';
        const wrapper = document.createElement('div');
        wrapper.className = `alert alert-${type} mt-2`;
        wrapper.role = 'alert';
        wrapper.textContent = text;
        msgContainer.appendChild(wrapper);
        if(timeout > 0){
            setTimeout(()=>{
                if(msgContainer.contains(wrapper)) msgContainer.removeChild(wrapper);
            }, timeout);
        }
    }

    function validate(fields){
        const errors = [];
        if(!fields.name) errors.push('Podaj imię i nazwisko.');
        if(!fields.email) errors.push('Podaj adres e-mail.');
        else {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!re.test(fields.email)) errors.push('Podaj poprawny adres e-mail.');
        }
        if(!fields.message) errors.push('Wpisz treść wiadomości.');
        return errors;
    }

    async function postToEndpoint(endpoint, formData){
        const controller = new AbortController();
        const timeout = 15000;
        const id = setTimeout(()=> controller.abort(), timeout);
        try{
            const res = await fetch(endpoint, {
                method: 'POST',
                body: formData,
                headers: { 'Accept': 'application/json' },
                signal: controller.signal
            });
            clearTimeout(id);

            const contentType = res.headers.get('content-type') || '';
            let json = null;
            if (contentType.includes('application/json')) {
                json = await res.json().catch(()=>null);
            } else {
                const text = await res.text().catch(()=>null);
                if (text) json = { message: text };
            }

            if (res.ok) {
                if (json && json.ok === false) return { ok: false, json };
                return { ok: true, json };
            }
            return { ok: false, status: res.status, statusText: res.statusText, json };
        }catch(err){
            clearTimeout(id);
            return { ok: false, error: err && err.name === 'AbortError' ? 'timeout' : err };
        }
    }

    if (!form) return; // 👈 zabezpieczenie, jeśli formularza nie ma na danej stronie

    form.addEventListener('submit', async function(e){
        e.preventDefault();
        msgContainer.innerHTML = '';

        const name = (form.querySelector('#name')?.value || '').trim();
        const email = (form.querySelector('#email')?.value || '').trim();
        const subject = (form.querySelector('#subject')?.value || '').trim();
        const message = (form.querySelector('#message')?.value || '').trim();
        const hp = (form.querySelector('input[name="hp"]')?.value || '').trim();

        const fields = { name, email, subject, message };
        const errors = validate(fields);
        if(errors.length){
            showMessage('danger', errors.join(' '));
            return;
        }

        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Wysyłanie...';

        const endpoint = form.dataset.endpoint && form.dataset.endpoint.trim();
        if(endpoint){
            const fd = new FormData();
            fd.append('name', name);
            fd.append('email', email);
            fd.append('subject', subject);
            fd.append('message', message);
            fd.append('hp', hp);
            const result = await postToEndpoint(endpoint, fd);
            if(result.ok){
                showMessage('success', 'Wiadomość została wysłana. Dziękuję!');
                form.reset();
            } else {
                console.error('Form submit error', result);
                if(result.error === 'timeout'){
                    showMessage('danger', 'Serwer nie odpowiada (timeout). Spróbuj później.');
                } else if(result.json && result.json.error){
                    showMessage('danger', `Błąd serwera: ${result.json.error}`);
                } else if(result.status){
                    showMessage('danger', `Błąd serwera (${result.status} ${result.statusText}).`);
                } else {
                    showMessage('danger', 'Wystąpił błąd podczas wysyłania. Spróbuj ponownie lub użyj bezpośredniego maila.');
                }
            }
        } else {
            const mailSubject = encodeURIComponent(subject || 'Kontakt ze strony');
            const bodyLines = [
                `Imię i nazwisko: ${name}`,
                `E-mail: ${email}`,
                subject ? `Temat: ${subject}` : '',
                '',
                message
            ].filter(Boolean);
            const mailBody = encodeURIComponent(bodyLines.join('\n'));
            const mailto = `mailto:irynaromanow.art@gmail.com?subject=${mailSubject}&body=${mailBody}`;
            window.location.href = mailto;
            showMessage('info', 'Otwieram program pocztowy. Jeśli nic się nie dzieje, skopiuj treść i wyślij na irynaromanow.art@gmail.com');
            form.reset();
        }

        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
    });

})();
