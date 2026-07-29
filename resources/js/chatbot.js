export default function () {
    return {
        open: false,
        input: '',
        messages: [],
        loading: false,

        send() {
            const msg = this.input.trim();
            if (!msg || this.loading) return;

            this.messages.push({ role: 'user', text: msg });
            this.input = '';
            this.loading = true;

            fetch('/chatbot/ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
                },
                body: JSON.stringify({ message: msg })
            })
            .then(r => r.json())
            .then(data => {
                this.messages.push({ role: 'bot', text: data.answer });
            })
            .catch(() => {
                this.messages.push({ role: 'bot', text: 'Ocurrió un error. Intenta de nuevo.' });
            })
            .finally(() => {
                this.loading = false;
                this.$nextTick(() => {
                    this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
                });
            });
        }
    }
}
