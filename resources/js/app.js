import './bootstrap';

import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

import { Editor, Extension, Node, mergeAttributes } from '@tiptap/core';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import TextAlign from '@tiptap/extension-text-align';
import { TextStyle } from '@tiptap/extension-text-style';

import { Table } from '@tiptap/extension-table';
import { TableRow } from '@tiptap/extension-table-row';
import { TableCell } from '@tiptap/extension-table-cell';
import { TableHeader } from '@tiptap/extension-table-header';

const FontSize = Extension.create({
    name: 'fontSize',

    addOptions() {
        return {
            types: ['textStyle'],
        };
    },

    addGlobalAttributes() {
        return [
            {
                types: this.options.types,
                attributes: {
                    fontSize: {
                        default: null,
                        parseHTML: element => element.style.fontSize || null,
                        renderHTML: attributes => {
                            if (!attributes.fontSize) {
                                return {};
                            }

                            return {
                                style: `font-size: ${attributes.fontSize}`,
                            };
                        },
                    },
                },
            },
        ];
    },

    addCommands() {
        return {
            setFontSize: fontSize => ({ chain }) => {
                return chain().setMark('textStyle', { fontSize }).run();
            },
            unsetFontSize: () => ({ chain }) => {
                return chain()
                    .setMark('textStyle', { fontSize: null })
                    .removeEmptyTextStyle()
                    .run();
            },
        };
    },
});

const PageBreak = Node.create({
    name: 'pageBreak',

    group: 'block',

    atom: true,

    selectable: true,

    parseHTML() {
        return [
            {
                tag: 'div[data-page-break]',
            },
        ];
    },

    renderHTML({ HTMLAttributes }) {
        return [
            'div',
            mergeAttributes(HTMLAttributes, {
                'data-page-break': 'true',
                class: 'page-break',
            }),
            ['span', {}, 'Page break'],
        ];
    },

    addCommands() {
        return {
            insertPageBreak:
                () =>
                ({ commands }) => {
                    return commands.insertContent([
                        {
                            type: this.name,
                        },
                        {
                            type: 'paragraph',
                        },
                    ]);
                },
        };
    },

    addKeyboardShortcuts() {
        return {
            'Mod-Enter': () => this.editor.commands.insertPageBreak(),
        };
    },
});

window.ChronicaEditor = {
    Editor,
    StarterKit,
    Underline,
    TextAlign,
    TextStyle,
    FontSize,
    PageBreak,

    Table,
    TableRow,
    TableCell,
    TableHeader,
};

window.Alpine = Alpine;
window.lucide = { createIcons, icons };

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
});