/**
 * This configuration was generated using the CKEditor 5 Builder. You can modify it anytime using this link:
 * https://ckeditor.com/ckeditor-5/builder/#installation/NoRgLANARATAdAdjgZitEAGMA2Z2AcAnGAmBiBcoVQKxgzI5X7bYLYYxmH7Iw3s0UAKYA7NBgigIkySAjyQAXWgZyAQ2wwQUJUA=
 */

import {
	ClassicEditor,
	Autosave,
	Bold,
	Essentials,
	FontBackgroundColor,
	FontColor,
	FontFamily,
	FontSize,
	ImageEditing,
	ImageUtils,
	Italic,
	Paragraph,
	PlainTableOutput,
	RemoveFormat,
	Strikethrough,
	Table,
	TableCaption,
	TableCellProperties,
	TableColumnResize,
	TableLayout,
	TableProperties,
	TableToolbar,
	Underline,
    HtmlEmbed,
    SourceEditing
} from './ckeditor5/ckeditor5.js';
import './ckeditor5/ckeditor5.css';

/**
 * Create a free account with a trial: https://portal.ckeditor.com/checkout?plan=free
 */
const LICENSE_KEY = 'GPL'; // or <YOUR_LICENSE_KEY>.

const editorConfig = {
	toolbar: {
		items: [
			'undo',
			'redo',
			'|',
			'fontSize',
			'fontFamily',
			'fontColor',
			'fontBackgroundColor',
			'|',
			'bold',
			'italic',
			'underline',
			'strikethrough',
			'removeFormat',
			'|',
			'insertTable',
			'insertTableLayout',
            '|',
            'htmlEmbed',
            'sourceEditing'
		],
		shouldNotGroupWhenFull: false
	},
	plugins: [
		Autosave,
		Bold,
		Essentials,
		FontBackgroundColor,
		FontColor,
		FontFamily,
		FontSize,
		ImageEditing,
		ImageUtils,
		Italic,
		Paragraph,
		PlainTableOutput,
		RemoveFormat,
		Strikethrough,
		Table,
		TableCaption,
		TableCellProperties,
		TableColumnResize,
		TableLayout,
		TableProperties,
		TableToolbar,
		Underline,
        HtmlEmbed,
        SourceEditing
	],
	fontFamily: {
		supportAllValues: true
	},
	fontSize: {
		options: [10, 12, 14, 'default', 18, 20, 22],
		supportAllValues: true
	},
	licenseKey: LICENSE_KEY,
	menuBar: {
		isVisible: true
	},
	placeholder: 'Type or paste your content here!',
	table: {
		contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties']
	}
};

const ckField = document.querySelector('.ckeditor-field');
if (ckField) {
    ClassicEditor.create(ckField, editorConfig);
}