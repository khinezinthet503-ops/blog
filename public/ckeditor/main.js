document.addEventListener("DOMContentLoaded", () => {
    const textarea = document.querySelector(".body");
    if (!textarea) return;

    if (!window.CKEDITOR || !window.CKEDITOR.ClassicEditor) {
        console.error(
            "CKEDITOR or ClassicEditor is not available on window.CKEDITOR.",
        );
        return;
    }

    const {
        ClassicEditor,
        Essentials,
        Paragraph,
        Heading,
        Autoformat,
        Bold,
        Italic,
        Underline,
        Strikethrough,
        Link,
        AutoLink,
        List,
        BlockQuote,
        CodeBlock,
        Indent,
        Table,
        TableToolbar,
        HorizontalLine,
    } = window.CKEDITOR;

    ClassicEditor.create({
        attachTo: textarea,
        licenseKey: "GPL",
        plugins: [
            Essentials,
            Paragraph,
            Heading,
            Autoformat,
            Bold,
            Italic,
            Underline,
            Strikethrough,
            Link,
            AutoLink,
            List,
            BlockQuote,
            CodeBlock,
            Indent,
            Table,
            TableToolbar,
            HorizontalLine,
        ],
        toolbar: [
            "undo",
            "redo",
            "|",
            "heading",
            "|",
            "bold",
            "italic",
            "underline",
            "strikethrough",
            "|",
            "link",
            "bulletedList",
            "numberedList",
            "outdent",
            "indent",
            "|",
            "blockQuote",
            "codeBlock",
            "insertTable",
            "horizontalLine",
        ],
        table: {
            contentToolbar: ["tableColumn", "tableRow", "mergeTableCells"],
        },
    })
        .then((editor) => {
            textarea.form?.addEventListener("submit", () => {
                editor.updateSourceElement();
            });
        })
        .catch((error) => console.error(error));
});
