<?php

namespace App\Http\Controllers;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Http\Request;
use ZipArchive;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Shared\Html;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:draft,pending,approved,rejected,returned'],
        ]);

        $lesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $validated['title'],
            'subject' => $validated['subject'] ?? null,
            'grade_level' => $validated['grade_level'] ?? null,
            'content' => $validated['content'] ?? '',
            'status' => $validated['status'] ?? 'draft',
        ]);

        return response()->json([
            'message' => 'Lesson saved successfully.',
            'lesson' => $lesson,
            'update_url' => route('lesson.update', $lesson),
        ]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:draft,pending,approved,rejected,returned'],
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'subject' => $validated['subject'] ?? $lesson->subject,
            'grade_level' => $validated['grade_level'] ?? $lesson->grade_level,
            'content' => $validated['content'] ?? '',
            'status' => $validated['status'] ?? $lesson->status,
        ]);

        return response()->json([
            'message' => 'Lesson updated successfully.',
            'lesson' => $lesson,
            'update_url' => route('lesson.update', $lesson),
        ]);
    }

    public function edit(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        return view('teacher.create-lesson', [
            'lesson' => $lesson,
        ]);
    }

    public function downloadPdf(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $title = $validated['title'];
        $content = $validated['content'];

        $safeFileName = str($title)
            ->replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '')
            ->slug('-')
            ->value();

        if (!$safeFileName) {
            $safeFileName = 'lesson-plan';
        }

        $pdf = Pdf::loadView('teacher.pdf.lesson-plan', [
            'title' => $title,
            'content' => $content,
        ])->setPaper('a4', 'portrait');

        return $pdf->download($safeFileName . '.pdf');
    }
    public function downloadWord(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $title = $validated['title'];
        $content = $validated['content'];

        $safeFileName = str($title)
            ->replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '')
            ->slug('-')
            ->value();

        if (!$safeFileName) {
            $safeFileName = 'lesson-plan';
        }

        $phpWord = new PhpWord();

        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection([
            'paperSize' => 'A4',
            'marginTop' => 1134,
            'marginRight' => 1134,
            'marginBottom' => 1134,
            'marginLeft' => 1134,
        ]);

        $cleanContent = $this->prepareHtmlForWord($content);

        $parts = preg_split(
            '/<div[^>]*data-page-break=["\']true["\'][^>]*>.*?<\/div>/is',
            $cleanContent
        );

        foreach ($parts as $index => $part) {
            if ($index > 0) {
                $section->addPageBreak();
            }

            if (trim(strip_tags($part)) !== '') {
                Html::addHtml($section, $part, false, false);
            }
        }

        $tempPath = storage_path('app/temp-' . uniqid() . '.docx');

        IOFactory::createWriter($phpWord, 'Word2007')->save($tempPath);

        return response()->download($tempPath, $safeFileName . '.docx')->deleteFileAfterSend(true);
    }

    private function prepareHtmlForWord(string $html): string
    {
        $html = trim($html);

        // Remove empty ProseMirror paragraphs if needed
        $html = str_replace('<p></p>', '<p><br></p>', $html);

        // Give tables simple borders for Word output
        $html = preg_replace(
            '/<table(.*?)>/i',
            '<table$1 style="border-collapse: collapse; width: 100%;">',
            $html
        );

        $html = preg_replace(
            '/<td(.*?)>/i',
            '<td$1 style="border: 1px solid #555555; padding: 6px; vertical-align: top;">',
            $html
        );

        $html = preg_replace(
            '/<th(.*?)>/i',
            '<th$1 style="border: 1px solid #555555; padding: 6px; vertical-align: top; background-color: #eeeeee;">',
            $html
        );

        return '<div>' . $html . '</div>';
    }

    public function index()
    {
        return view('teacher.index');
    }

    public function draft()
    {
        return view('teacher.draft');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.create-lesson', [
            'lesson' => null,
        ]);
    }

    public function uploadTemplate(Request $request)
    {
        $validated = $request->validate([
            'template' => ['required', 'file', 'mimes:docx', 'extensions:docx', 'max:20480'],
        ]);

        $file = $validated['template'];
        $html = $this->convertDocxToHtml($file->getRealPath());

        return response()->json([
            'html' => $html,
        ]);
    }

    private function convertDocxToHtml(string $path): string
    {
        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            abort(422, 'Unable to open the uploaded DOCX file.');
        }

        $documentXml = $zip->getFromName('word/document.xml');

        if ($documentXml === false) {
            $zip->close();
            abort(422, 'The uploaded DOCX file does not contain readable document content.');
        }

        $numbering = $this->readDocxNumbering($zip);
        $document = $this->loadXml($documentXml);
        $body = $this->firstElementByLocalName($document, 'body');
        $html = '';
        $openList = null;

        foreach ($body?->childNodes ?? [] as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            if ($child->localName === 'p') {
                $listType = $this->paragraphListType($child, $numbering);

                if ($listType) {
                    if ($openList !== $listType) {
                        if ($openList) {
                            $html .= '</' . $openList . '>';
                        }

                        $html .= '<' . $listType . '>';
                        $openList = $listType;
                    }

                    $html .= '<li>' . ($this->paragraphInlineHtml($child) ?: '<br>') . '</li>';
                    continue;
                }

                if ($openList) {
                    $html .= '</' . $openList . '>';
                    $openList = null;
                }

                $tag = $this->paragraphTag($child);
                $content = $this->paragraphInlineHtml($child);
                $html .= '<' . $tag . '>' . ($content ?: '<br>') . '</' . $tag . '>';
                continue;
            }

            if ($openList) {
                $html .= '</' . $openList . '>';
                $openList = null;
            }

            if ($child->localName === 'tbl') {
                $html .= $this->tableHtml($child);
            }
        }

        if ($openList) {
            $html .= '</' . $openList . '>';
        }

        $zip->close();

        return $html ?: '<p></p>';
    }

    private function readDocxNumbering(ZipArchive $zip): array
    {
        $numberingXml = $zip->getFromName('word/numbering.xml');

        if ($numberingXml === false) {
            return [];
        }

        $document = $this->loadXml($numberingXml);
        $abstractFormats = [];
        $numFormats = [];

        foreach ($this->elementsByLocalName($document, 'abstractNum') as $abstractNum) {
            $abstractId = $this->attributeValue($abstractNum, 'abstractNumId');
            $format = 'bullet';

            foreach ($this->elementsByLocalName($abstractNum, 'numFmt') as $numFormat) {
                $format = $this->attributeValue($numFormat, 'val') ?: $format;
                break;
            }

            if ($abstractId !== null) {
                $abstractFormats[$abstractId] = $format;
            }
        }

        foreach ($this->elementsByLocalName($document, 'num') as $num) {
            $numId = $this->attributeValue($num, 'numId');
            $abstractId = null;

            foreach ($this->elementsByLocalName($num, 'abstractNumId') as $abstractNumId) {
                $abstractId = $this->attributeValue($abstractNumId, 'val');
                break;
            }

            if ($numId !== null && $abstractId !== null) {
                $numFormats[$numId] = $abstractFormats[$abstractId] ?? 'bullet';
            }
        }

        return $numFormats;
    }

    private function paragraphListType(DOMElement $paragraph, array $numbering): ?string
    {
        $numId = null;

        foreach ($this->elementsByLocalName($paragraph, 'numId') as $numIdElement) {
            $numId = $this->attributeValue($numIdElement, 'val');
            break;
        }

        if ($numId === null) {
            return null;
        }

        return in_array($numbering[$numId] ?? 'bullet', ['decimal', 'upperRoman', 'lowerRoman', 'upperLetter', 'lowerLetter'], true)
            ? 'ol'
            : 'ul';
    }

    private function paragraphTag(DOMElement $paragraph): string
    {
        foreach ($this->elementsByLocalName($paragraph, 'pStyle') as $style) {
            $value = strtolower((string) $this->attributeValue($style, 'val'));

            if (str_contains($value, 'heading1') || $value === 'title') {
                return 'h1';
            }

            if (str_contains($value, 'heading2') || str_contains($value, 'subtitle')) {
                return 'h2';
            }

            if (str_contains($value, 'heading3')) {
                return 'h3';
            }
        }

        return 'p';
    }

    private function tableHtml(DOMElement $table): string
    {
        $rows = '';

        foreach ($this->directChildrenByLocalName($table, 'tr') as $row) {
            $cells = '';

            foreach ($this->directChildrenByLocalName($row, 'tc') as $cell) {
                $cellContent = '';

                foreach ($this->directChildrenByLocalName($cell, 'p') as $paragraph) {
                    $cellContent .= '<p>' . ($this->paragraphInlineHtml($paragraph) ?: '<br>') . '</p>';
                }

                $cells .= '<td>' . ($cellContent ?: '<br>') . '</td>';
            }

            $rows .= '<tr>' . $cells . '</tr>';
        }

        return '<table><tbody>' . $rows . '</tbody></table>';
    }

    private function paragraphInlineHtml(DOMElement $paragraph): string
    {
        $html = '';

        foreach ($this->elementsByLocalName($paragraph, 'r') as $run) {
            if ($this->hasAncestorLocalName($run, 'del')) {
                continue;
            }

            $runHtml = $this->runTextHtml($run);

            if ($runHtml === '') {
                continue;
            }

            $html .= $this->wrapRunFormatting($run, $runHtml);
        }

        return $html;
    }

    private function runTextHtml(DOMElement $run): string
    {
        $text = '';

        foreach ($run->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            if ($child->localName === 't') {
                $text .= e($child->textContent);
            }

            if ($child->localName === 'tab') {
                $text .= '&nbsp;&nbsp;&nbsp;&nbsp;';
            }

            if ($child->localName === 'br') {
                $text .= '<br>';
            }
        }

        return $text;
    }

    private function wrapRunFormatting(DOMElement $run, string $html): string
    {
        $styles = [];

        if ($this->firstElementByLocalName($run, 'b')) {
            $html = '<strong>' . $html . '</strong>';
        }

        if ($this->firstElementByLocalName($run, 'i')) {
            $html = '<em>' . $html . '</em>';
        }

        if ($this->firstElementByLocalName($run, 'u')) {
            $html = '<u>' . $html . '</u>';
        }

        foreach ($this->elementsByLocalName($run, 'sz') as $size) {
            $halfPoints = (float) ($this->attributeValue($size, 'val') ?? 0);

            if ($halfPoints > 0) {
                $styles[] = 'font-size: ' . ($halfPoints / 2) . 'pt';
            }

            break;
        }

        foreach ($this->elementsByLocalName($run, 'color') as $color) {
            $value = $this->attributeValue($color, 'val');

            if ($value && !in_array(strtolower($value), ['auto', 'none'], true)) {
                $styles[] = 'color: #' . e($value);
            }

            break;
        }

        if ($styles) {
            $html = '<span style="' . implode('; ', $styles) . '">' . $html . '</span>';
        }

        return $html;
    }

    private function loadXml(string $xml): DOMDocument
    {
        $document = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $document->loadXML($xml);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $document;
    }

    private function directChildrenByLocalName(DOMNode $node, string $localName): array
    {
        return array_values(array_filter(iterator_to_array($node->childNodes), fn($child) => $child instanceof DOMElement && $child->localName === $localName));
    }

    private function elementsByLocalName(DOMNode $node, string $localName): array
    {
        $elements = [];

        foreach ($node->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            if ($child->localName === $localName) {
                $elements[] = $child;
            }

            $elements = array_merge($elements, $this->elementsByLocalName($child, $localName));
        }

        return $elements;
    }

    private function firstElementByLocalName(DOMNode $node, string $localName): ?DOMElement
    {
        foreach ($this->elementsByLocalName($node, $localName) as $element) {
            return $element;
        }

        return null;
    }

    private function hasAncestorLocalName(DOMNode $node, string $localName): bool
    {
        $parent = $node->parentNode;

        while ($parent) {
            if ($parent instanceof DOMElement && $parent->localName === $localName) {
                return true;
            }

            $parent = $parent->parentNode;
        }

        return false;
    }

    private function attributeValue(DOMElement $element, string $localName): ?string
    {
        foreach ($element->attributes ?? [] as $attribute) {
            if ($attribute->localName === $localName) {
                return $attribute->value;
            }
        }

        return null;
    }

    public function dll()
    {
        return view('teacher.submitted-dll');
    }

    public function approved()
    {
        return view('teacher.approved-lesson');
    }

    public function archive()
    {
        return view('teacher.archive');
    }

    public function notifications()
    {
        return view('notifications.index');
    }
    public function settings()
    {
        return view('teacher.settings');
    }
}
