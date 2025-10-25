<?php
$library = [
  "Fiction" => [
    "Fantasy" => ["Harry Potter", "The Hobbit"],
    "Mystery" => ["Sherlock Holmes", "Gone Girl"],
  ],
  "Non-Fiction" => [
    "Science"   => ["A Brief History of Time", "The Selfish Gene"],
    "Biography" => ["Steve Jobs", "Becoming"],
  ],
  "Poetry" => [
    "Modern" => ["Milk and Honey", "The Sun and Her Flowers"],
  ],
];

$bookInfo = [
  "Harry Potter"               => ["author" => "J.K. Rowling",       "year" => 1997, "genre" => "Fantasy"],
  "The Hobbit"                 => ["author" => "J.R.R. Tolkien",     "year" => 1937, "genre" => "Fantasy"],
  "Sherlock Holmes"            => ["author" => "Arthur Conan Doyle", "year" => 1892, "genre" => "Mystery"],
  "Gone Girl"                  => ["author" => "Gillian Flynn",      "year" => 2012, "genre" => "Thriller"],
  "A Brief History of Time"    => ["author" => "Stephen Hawking",    "year" => 1988, "genre" => "Science"],
  "The Selfish Gene"           => ["author" => "Richard Dawkins",    "year" => 1976, "genre" => "Science"],
  "Steve Jobs"                 => ["author" => "Walter Isaacson",    "year" => 2011, "genre" => "Biography"],
  "Becoming"                   => ["author" => "Michelle Obama",     "year" => 2018, "genre" => "Biography"],
  "Milk and Honey"             => ["author" => "Rupi Kaur",          "year" => 2014, "genre" => "Poetry"],
  "The Sun and Her Flowers"    => ["author" => "Rupi Kaur",          "year" => 2017, "genre" => "Poetry"],
];

function getBookInfo(string $title, array $bookInfo): ?array {
  return $bookInfo[$title] ?? null;
}

function collectTitles(array $node, array &$out) {
  foreach ($node as $key => $val) {
    if (is_array($val)) {
      if (!empty($val) && array_keys($val) === range(0, count($val) - 1)) {
        foreach ($val as $title) $out[] = $title;
      } else {
        collectTitles($val, $out);
      }
    }
  }
}

function displayLibrary(array $library) {
  echo '<ul>';
  foreach ($library as $key => $val) {
    echo '<li>';
    if (is_array($val)) {
      echo '<strong>' . htmlspecialchars($key) . '</strong>';
      displayLibrary($val);
    } else {
      $link = '?book=' . urlencode($val);
      echo '<a href="' . $link . '">' . htmlspecialchars($val) . '</a>';
    }
    echo '</li>';
  }
  echo '</ul>';
}

class Node {
  public string $data;
  public ?Node $left;
  public ?Node $right;
  public function __construct(string $data) {
    $this->data  = $data;
    $this->left  = null;
    $this->right = null;
  }
}

class BinarySearchTree {
  public ?Node $root = null;
  public function insert(string $data): void {
    $this->root = $this->insertRec($this->root, $data);
  }
  private function insertRec(?Node $node, string $data): Node {
    if ($node === null) return new Node($data);
    $cmp = strcasecmp($data, $node->data);
    if ($cmp < 0) $node->left = $this->insertRec($node->left, $data);
    elseif ($cmp > 0) $node->right = $this->insertRec($node->right, $data);
    return $node;
  }
  public function search(string $data): bool {
    return $this->searchRec($this->root, $data);
  }
  private function searchRec(?Node $node, string $data): bool {
    if ($node === null) return false;
    $cmp = strcasecmp($data, $node->data);
    if ($cmp === 0) return true;
    if ($cmp < 0) return $this->searchRec($node->left, $data);
    return $this->searchRec($node->right, $data);
  }
  public function inorder(): array {
    $out = [];
    $this->inorderRec($this->root, $out);
    return $out;
  }
  private function inorderRec(?Node $node, array &$out): void {
    if ($node === null) return;
    $this->inorderRec($node->left, $out);
    $out[] = $node->data;
    $this->inorderRec($node->right, $out);
  }
}

$titles = [];
collectTitles($library, $titles);
$bst = new BinarySearchTree();
foreach ($titles as $t) $bst->insert($t);

$selectedBook = $_GET['book'] ?? '';
$searchQuery  = $_GET['q'] ?? '';
$searchHit = $searchQuery ? $bst->search($searchQuery) : null;
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Digital Library Organizer</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #000814;
    color: #e0e0e0;
    margin: 0;
    padding: 20px;
  }

  h1 {
    color: #00b4d8;
    border-bottom: 2px solid #00b4d8;
    padding-bottom: 5px;
  }

  a {
    color: #00b4d8;
    text-decoration: none;
  }
  a:hover {
    text-decoration: underline;
  }

  ul {
    list-style: none;
    padding-left: 20px;
  }

  li {
    margin: 6px 0;
  }

  .container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
  }

  input, button {
    padding: 10px;
    border: none;
    border-radius: 8px;
  }

  input {
    width: 70%;
    background: #001d3d;
    color: white;
  }

  button {
    background-color: #00b4d8;
    color: black;
    font-weight: bold;
    cursor: pointer;
  }

  button:hover {
    background-color: #0096c7;
  }

  .card {
    background: #001d3d;
    padding: 20px;
    border-radius: 10px;
  }

  .note {
    color: #8ecae6;
    font-size: 14px;
  }

  ol {
    padding-left: 20px;
  }

  ol li {
    margin: 4px 0;
  }
</style>
</head>
<body>
  <h1>📘 Digital Library Organizer</h1>

  <div class="container">
    <div class="card">
      <h2>📂 Library Categories</h2>
      <?php displayLibrary($library); ?>
    </div>

    <div class="card">
      <h2>🔍 Search</h2>
      <form method="get">
        <input type="text" name="q" placeholder="Search title..." value="<?php echo htmlspecialchars($searchQuery); ?>">
        <button type="submit">Search</button>
      </form>
      <?php
      if ($searchQuery !== '') {
        if ($searchHit) {
          echo "<p>✅ Found: <a href='?book=" . urlencode($searchQuery) . "'>$searchQuery</a></p>";
        } else {
          echo "<p>❌ Not found: " . htmlspecialchars($searchQuery) . "</p>";
        }
      }
      ?>
    </div>
  </div>

  <div class="card" style="margin-top:30px;">
    <h2>📖 Book Details</h2>
    <?php
    if ($selectedBook) {
      $info = getBookInfo($selectedBook, $bookInfo);
      if ($info) {
        echo "<p><strong>Title:</strong> $selectedBook</p>";
        echo "<p><strong>Author:</strong> {$info['author']}</p>";
        echo "<p><strong>Year:</strong> {$info['year']}</p>";
        echo "<p><strong>Genre:</strong> {$info['genre']}</p>";
      } else {
        echo "<p>Book information not found.</p>";
      }
    } else {
      echo "<p class='note'>Select a book from the left or use the search above to view details.</p>";
    }
    ?>
  </div>

  <div class="card" style="margin-top:30px;">
    <h2>📚 Titles A–Z</h2>
    <ol>
      <?php foreach ($bst->inorder() as $title): ?>
        <li><a href="?book=<?php echo urlencode($title); ?>"><?php echo htmlspecialchars($title); ?></a></li>
      <?php endforeach; ?>
    </ol>
  </div>
</body>
</html>
