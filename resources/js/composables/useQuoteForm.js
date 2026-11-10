import { useForm } from '@inertiajs/vue3';

export function useQuoteForm({ onSuccess, serviceId = null } = {}) {
    const form = useForm({
        name: '',
        email: '',
        phone: '',
        client_type: '',
        service_id: serviceId ?? '',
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
