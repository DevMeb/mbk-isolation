import { useForm } from '@inertiajs/vue3';

export function useQuoteForm({ onSuccess, onError, serviceId = null } = {}) {
    const form = useForm({
        name: '',
        company: '',
        email: '',
        phone: '',
        client_type: '',
        service_id: serviceId ?? '',
        location: '',
        message: '',
        // Champ piège anti-robots, invisible pour les visiteurs
        site_web: '',
    });

    function submit() {
        form.post('/devis', {
            onSuccess: () => {
                form.reset();
                onSuccess?.();
            },
            onError: () => onError?.(),
        });
    }

    return { form, submit };
}
