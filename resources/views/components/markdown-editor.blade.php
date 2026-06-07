@props(['content'])

<div
    x-data="tiptapEditor(@entangle('content'))"
    x-init="initEditor()"
    class="bg-white rounded-md border shadow-sm ring-1 ring-inset ring-gray-300 focus-within:ring-2 focus-within:ring-inset focus-within:ring-indigo-600"
>
  <div x-ref="editor" class="min-h-[512px] prose prose-sm max-w-none py-1.5 px-3"></div>
</div>

@push('scripts')
<script type="module">
  import { Editor } from '@tiptap/core';
  import StarterKit from '@tiptap/starter-kit';
  import Markdown from 'tiptap-markdown';

  window.tiptapEditor = (contentRef) => {
  return {
    editor: null,
    initEditor() {
      this.editor = new Editor({
        content: contentRef.value ?? '',
        extensions: [
          StarterKit,
          Markdown,
        ],
        editorProps: {
          attributes: {
            class: 'min-h-[512px] prose prose-sm max-w-none py-1.5 px-3',
          },
        },
        onUpdate: ({ editor }) => {
          contentRef.set(editor.storage.markdown.getMarkdown());
        },
      });
      this.editor.mount(this.$refs.editor);

      this.$watch(() => contentRef.value, (value) => {
        if (value !== this.editor.storage.markdown.getMarkdown()) {
          this.editor.commands.setContent(value);
        }
      });
    },
  }
  }
</script>
@endpush    