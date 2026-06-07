// import { Editor } from '@tiptap/core'
// import StarterKit from '@tiptap/starter-kit'

// window.setupEditor = function (content) {
//   let editor

//   return {
//     content: content,

//     init(element) {
//       editor = new Editor({
//         element: element,
//         extensions: [
//             StarterKit,
//             Markdown,
//         ],
//         content: this.content ? this.content : '',
//         onUpdate: ({ editor }) => {
//           this.content = editor.storage.markdown.getMarkdown()
//         },
//       })

//       this.editor = editor

//       // ✅ Livewire → Editor (set Markdown as source)
//       this.$watch('content', (content) => {
//         if (content === editor.storage.markdown.getMarkdown()) return
//         editor.commands.setContent(content) // accepts Markdown
//       })

//       // ✅ Ensure editor starts with current Livewire Markdown
//       editor.commands.setContent(this.content)
//     },
//   }
// }
