async function completeGame({
    url,
    score = 0,
    extraData = {},
    nextButtonId = 'btn-next',
    fallbackUrl = '/Siswa/lobby',
    fallbackText = 'Ke Lobby 🏠',
    onSuccess = null,
}) {

    const btn =
        document.getElementById(nextButtonId) ||
        document.getElementById('btnNextSoal');

    // 🔥 STATE: LOADING
    if (btn) {
        btn.textContent = 'Menyimpan... ⏳';
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '0.6';
    }

    try {

        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken
            },
            body: JSON.stringify({
                score,
                ...extraData
            })
        });

        const data = await response.json();

        console.log('GAME COMPLETE:', data);

        if (!data.success) {
            throw new Error('Response gagal');
        }

        if (onSuccess) {
            onSuccess(data);
        }

        // 🔥 STATE: SUCCESS
        if (btn) {

            // if (data.paket_id) {
                
            //     btn.href = `/Siswa/soal/play/${data.paket_id}`;
            if (data.sub_materi_id) {

                btn.href = `/Siswa/soal/play/${data.sub_materi_id}`;
                btn.textContent = 'Kerjakan Soal 📝';

                // aktifkan lagi
                btn.style.pointerEvents = 'auto';
                btn.style.opacity = '1';

            } else if (data.next_sub_id) {

                btn.href = `/Siswa/sub-materi/${data.next_sub_id}`;
                btn.textContent = 'Berikutnya ➡️';

                btn.style.pointerEvents = 'auto';
                btn.style.opacity = '1';

            } else {

                btn.href = fallbackUrl;
                btn.textContent = fallbackText;

                btn.style.pointerEvents = 'auto';
                btn.style.opacity = '1';
            }
        }

        return data;

    } catch (err) {

        console.error('COMPLETE GAME ERROR:', err);

        if (btn) {
            btn.textContent = 'Gagal menyimpan ❌';
            btn.style.pointerEvents = 'none';
        }

        return {
            success: false,
            error: err.message
        };
    }
}