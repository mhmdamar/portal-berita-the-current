import './bootstrap';

import Alpine from 'alpinejs';

import Quill from 'quill';
import 'quill/dist/quill.snow.css';

// Konfigurasi Alpine.js
window.Alpine = Alpine;

Alpine.start();

// Konfigurasi Quill Editor
document.addEventListener('DOMContentLoaded', () => {
    const editorElement = document.querySelector('#editor');
    const contentInput = document.querySelector('#content');

    // Jalankan Quill hanya jika editor tersedia
    if (!editorElement || !contentInput) {
        return;
    }

    // Membuat editor dengan toolbar
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ header: [1, 2, 3, false] }],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote'],
                ['clean']
            ]
        }
    });

    // Menampilkan isi artikel lama saat mengedit
    const initialContent = contentInput.value;

    if (initialContent) {
        quill.clipboard.dangerouslyPasteHTML(initialContent);
    }

    // Mengambil form tempat editor berada
    const form = editorElement.closest('form');

    // Mengirim isi editor saat form disimpan
    if (form) {
        form.addEventListener('submit', () => {
            contentInput.value = quill.getSemanticHTML();
        });
    }
});