<div id="inactivity-modal"
     class="position-fixed bg-opacity-75 d-none w-100 h-100 top-0 start-0 align-items-center justify-content-center"
     style="z-index: 9999; background-color: rgba(0, 0, 0, 0.5)">
    <div class="modal-content d-flex align-items-center justify-content-center shadow-lg"
         style="max-width: 400px; background-color: white; padding: 10px;">
        <p>Você ainda está por aí? <strong id="modal-countdown">10</strong> Segundos</p>
        <div class="buttons d-flex align-items-center justify-content-center gap-2">
            <button class="btn btn-info" id="btn-stay">Sim</button>
            <button class="btn btn-danger" id="btn-logout">Não</button>
        </div>
    </div>
    <form action="{{ route('auth.logout') }}" method="post" class="d-none" id="logout-form">
        @csrf
    </form>
</div>
<script>
    let idleTime = 0;
    const modal = document.getElementById('inactivity-modal');
    const countdownEl = document.getElementById('modal-countdown');
    const logoutForm = document.getElementById('logout-form');

    const reset = () => {
        if (modal.classList.contains('d-flex')) {
            return;
        }
        idleTime = 0;
    }
    ['mousemove', 'click', 'scroll', 'keydown', 'touchstart'].forEach(e => window.addEventListener(e, reset));

    setInterval(() => {
        idleTime++;
        console.log(idleTime);
        if (idleTime === 60) {
            modal.classList.replace('d-none', 'd-flex');
        }
        if (idleTime >= 60) {
            const remaining = 70 - idleTime;
            countdownEl.textContent = remaining;
            if (remaining <= 0) {
                logoutForm.submit();
            }
        }
    }, 1000);
    document.getElementById('btn-stay').onclick = () => {
        idleTime = 0;
        modal.classList.replace('d-flex', 'd-none');
    }
    document.getElementById('btn-logout').onclick = () => logoutForm.submit();
</script>
