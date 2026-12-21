<?php
/**
 * Name: Samuel Sidzyik
 * Assignment: Module 11
 * Purpose: Retrieve Module 8 game collection records and create a PDF report.
 */

declare(strict_types=1);

require_once __DIR__ . '/SidzyikFunctions.php';
require_once __DIR__ . '/SamFPDF/fpdf.php';

/**
 * Retrieve all game collection records from MySQL.
 * @return array<int, array<string, mixed>> Games sorted by title.
 */
function getGames(): array
{
    $database = connectDatabase();
    try {
        $sql = 'SELECT title, platform, hoursPlayed, releaseYear, favorite
                FROM sam_game_collection ORDER BY title ASC';
        $result = $database->query($sql);
        $games = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        return $games;
    } finally {
        $database->close();
    }
}

/** PDF report for the personal game collection. */
class GamePDF extends FPDF
{
    private array $widths = [83, 38, 39, 38, 34];

    /** Display the report introduction and column headings on each page. */
    public function Header(): void
    {
        $this->SetTextColor(30, 58, 91);
        $this->SetFont('Times', 'B', 22);
        $this->Cell(0, 12, "Sam's Game Collection", 0, 1, 'C');
        $this->SetFont('Helvetica', '', 10);
        $this->SetTextColor(50, 60, 70);
        $this->MultiCell(0, 6,
            'This report displays the games in my personal collection, including ' .
            'their platform, hours played, release year, and favorite status. ' .
            'All records are retrieved from my Module 8 database.');
        $this->Ln(6);
        $this->SetFillColor(30, 58, 91);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Helvetica', 'B', 10);
        foreach (['Game Title', 'Platform', 'Hours Played', 'Release Year', 'Favorite'] as $i => $heading) {
            $this->Cell($this->widths[$i], 10, $heading, 1, 0, 'C', true);
        }
        $this->Ln();
    }

    /** Display the report footer and current page number. */
    public function Footer(): void
    {
        $this->SetY(-17);
        $this->SetDrawColor(180, 190, 205);
        $this->Line(12, $this->GetY(), 244, $this->GetY());
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(90, 100, 115);
        $this->Cell(116, 10, 'Game Collection | Samuel Sidzyik', 0, 0);
        $this->Cell(116, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }

    /**
     * Convert database text into a character encoding supported by FPDF.
     * @param string $text Text retrieved from MySQL.
     * @return string Converted text.
     */
    private function pdfText(string $text): string
    {
        $converted = iconv('UTF-8', 'Windows-1252//TRANSLIT', $text);
        return $converted === false ? '?' : $converted;
    }

    /**
     * Add a game record as a row in the report table.
     * @param array<string, mixed> $game Game database record.
     * @param int $index Row number used for alternating colors.
     */
    public function addGame(array $game, int $index): void
    {
        if ($this->GetY() + 12 > $this->GetPageHeight() - 23) {
            $this->AddPage();
        }
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(40, 50, 65);
        if ($index % 2 === 0) {
            $this->SetFillColor(255, 255, 255);
        } else {
            $this->SetFillColor(235, 241, 248);
        }
        $values = [
            $this->pdfText((string) $game['title']),
            $this->pdfText((string) $game['platform']),
            number_format((int) $game['hoursPlayed']),
            (string) $game['releaseYear'],
            (int) $game['favorite'] === 1 ? 'Yes' : 'No'
        ];
        foreach ($values as $i => $value) {
            $this->Cell($this->widths[$i], 12, $value, 1, 0,
                $i === 0 ? 'L' : 'C', true);
        }
        $this->Ln();
    }

    /**
     * Display the number of games, total hours, and favorites.
     * @param array<int, array<string, mixed>> $games All retrieved records.
     */
    public function addTableFooter(array $games): void
    {
        if ($this->GetY() + 12 > $this->GetPageHeight() - 23) {
            $this->AddPage();
        }
        $hours = 0;
        $favorites = 0;
        foreach ($games as $game) {
            $hours += (int) $game['hoursPlayed'];
            if ((int) $game['favorite'] === 1) {
                $favorites++;
            }
        }
        $summary = 'Games: ' . count($games) . ' | Hours Played: ' .
            number_format($hours) . ' | Favorites: ' . $favorites;
        $this->SetFont('Helvetica', 'B', 10);
        $this->SetFillColor(208, 223, 239);
        $this->SetTextColor(30, 58, 91);
        $this->Cell(array_sum($this->widths), 12, $summary, 1, 1, 'C', true);
    }
}

/**
 * Build the PDF using all retrieved game records.
 * @param array<int, array<string, mixed>> $games All game records.
 * @return GamePDF Completed PDF report.
 */
function createGamePDF(array $games): GamePDF
{
    $pdf = new GamePDF('L', 'mm', 'Letter');
    $pdf->SetMargins(12, 12, 12);
    $pdf->SetAutoPageBreak(false);
    $pdf->SetTitle("Sam's Game Collection");
    $pdf->SetAuthor('Samuel Sidzyik');
    $pdf->AliasNbPages();
    $pdf->AddPage();

    if ($games === []) {
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->Cell(232, 12, 'No games were found in the database.', 1, 1, 'C');
    } else {
        foreach ($games as $index => $game) {
            $pdf->addGame($game, $index);
        }
    }
    $pdf->addTableFooter($games);
    return $pdf;
}

// Retrieve the records, generate the report, and send it to the browser.
try {
    $games = getGames();
    $pdf = createGamePDF($games);
    $pdf->Output('I', 'Sam Game Collection.pdf');
} catch (mysqli_sql_exception $exception) {
    error_log('Game PDF database error: ' . $exception->getMessage());
    http_response_code(500);
    echo 'Unable to generate the game collection report.';
}
