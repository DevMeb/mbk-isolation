# Toast

A short confirmation message on marine with an orange left edge, closed by its × button or after 5 seconds.

Static rendition transcribed from `resources/js/components/ui/Toast.vue`.

## Props (Vue)
`message` (required), `duration` in ms (default 5000). Emits `dismiss`.

## Rules
- Fixed bottom-right from 640px (`space-6` from the edges, max 28rem wide); full width minus `space-4` on phones.
- Ground `marine-900`, text `white`, 4px `accent-500` left border, `radius-sm`, `shadow-lg`.
- `role="status"`: say what happened in a complete sentence (« Votre demande de devis a bien été envoyée. »). Errors belong next to the field, not in a toast.
