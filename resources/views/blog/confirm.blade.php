<style>
    .confirm {
        margin: auto;
        width: 320px;
        max-width: 90vw;
        box-sizing: border-box;
        border: 0;
        border-radius: 10px;
        padding: 20px;
        color: #111827;
    }

    .confirm::backdrop {
        background: rgba(0, 0, 0, .4);
    }

    .confirm h3 {
        margin: 0 0 8px;
        font-size: 15px;
    }

    .confirm p {
        margin: 0 0 18px;
        font-size: 13px;
        color: #6b7280;
    }

    .confirm form {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin: 0;
    }

    .confirm button {
        padding: 8px 16px;
        border-radius: 6px;
        border: 1px solid #d1d5db;
        background: #fff;
        cursor: pointer;
    }

    .confirm button[type=submit] {
        background: #d33b3b;
        border-color: #d33b3b;
        color: #fff;
    }
</style>

<dialog class="confirm" id="confirm">
    <h3></h3>
    <p></p>
    <form method="POST">
        @csrf
        @method('DELETE')
        <button type="button" onclick="this.closest('dialog').close()" autofocus>Cancel</button>
        <button type="submit"></button>
    </form>
</dialog>

<script>
    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-confirm]');
        if (!trigger) return;

        const box = document.getElementById('confirm');
        box.querySelector('h3').textContent = trigger.dataset.title;
        box.querySelector('p').textContent = trigger.dataset.message;
        box.querySelector('form').action = trigger.dataset.confirm;
        box.querySelector('[type=submit]').textContent = trigger.dataset.label || 'Delete';
        box.showModal();
    });
</script>