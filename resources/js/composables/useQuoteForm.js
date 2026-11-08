import { useForm } from '@inertiajs/vue3';

export function useQuoteForm({ onSuccess } = {}) {
    const form = useForm({
        name: '',
        email: '',
        phone: '',
        client_type: '',
        service_id: '',
        location: '',
        message: '',
    });

    function submit() {
        form.post('/devis', {
            onSuccess: () => {
                form.reset();
                onSuccess?.();
            },
        });
    }

    return { form, submit };
}
