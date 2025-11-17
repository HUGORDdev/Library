import { useState } from "react";
import { BookCatalog } from "./components/BookCatalog";
import { BookDetails } from "./components/BookDetails";
// import { ReadingList } from "./components/AddBook";
import { Library, BookMarked, Search, PenLine, Trash, Plus } from "lucide-react";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "./components/ui/tabs";
import { Input } from "./components/ui/input";
import AddBook from "./components/AddBook";
// import 

export interface Book {
  id: string;
  title: string;
  author: string;
  isbn: string;
  category: string;
  description: string;
  coverImage: string;
  publishedYear: number;
  available: boolean;
  rating: number;
}

export default function App() {
  const [selectedBook, setSelectedBook] = useState<Book | null>(null);
  const [readingList, setReadingList] = useState<string[]>([]);
  const [searchQuery, setSearchQuery] = useState("");

  const books: Book[] = [
    {
      id: "1",
      title: "To Kill a Mockingbird",
      author: "Harper Lee",
      isbn: "978-0-06-112008-4",
      category: "Fiction",
      description: "A gripping tale of racial injustice and childhood innocence in the American South.",
      coverImage: "book classic",
      publishedYear: 1960,
      available: true,
      rating: 4.8
    },
    {
      id: "2",
      title: "1984",
      author: "George Orwell",
      isbn: "978-0-452-28423-4",
      category: "Fiction",
      description: "A dystopian social science fiction novel and cautionary tale about the dangers of totalitarianism.",
      coverImage: "dystopian city",
      publishedYear: 1949,
      available: true,
      rating: 4.7
    },
    {
      id: "3",
      title: "The Great Gatsby",
      author: "F. Scott Fitzgerald",
      isbn: "978-0-7432-7356-5",
      category: "Fiction",
      description: "A portrait of the Jazz Age in all of its decadence and excess.",
      coverImage: "art deco party",
      publishedYear: 1925,
      available: false,
      rating: 4.5
    },
    {
      id: "4",
      title: "Sapiens",
      author: "Yuval Noah Harari",
      isbn: "978-0-06-231609-7",
      category: "Non-Fiction",
      description: "A brief history of humankind exploring how Homo sapiens came to dominate the world.",
      coverImage: "human evolution",
      publishedYear: 2011,
      available: true,
      rating: 4.6
    },
    {
      id: "5",
      title: "Educated",
      author: "Tara Westover",
      isbn: "978-0-399-59050-4",
      category: "Biography",
      description: "A memoir about a young woman who leaves her survivalist family and goes on to earn a PhD from Cambridge.",
      coverImage: "mountain landscape education",
      publishedYear: 2018,
      available: true,
      rating: 4.7
    },
    {
      id: "6",
      title: "The Hobbit",
      author: "J.R.R. Tolkien",
      isbn: "978-0-547-92822-7",
      category: "Fantasy",
      description: "A fantasy novel about the quest of home-loving Bilbo Baggins to win a share of treasure.",
      coverImage: "fantasy mountain adventure",
      publishedYear: 1937,
      available: true,
      rating: 4.8
    },
    {
      id: "7",
      title: "Thinking, Fast and Slow",
      author: "Daniel Kahneman",
      isbn: "978-0-374-53556-7",
      category: "Psychology",
      description: "Explores the two systems that drive the way we think and make choices.",
      coverImage: "brain thinking concept",
      publishedYear: 2011,
      available: true,
      rating: 4.5
    },
    {
      id: "8",
      title: "The Silent Patient",
      author: "Alex Michaelides",
      isbn: "978-1-250-30170-7",
      category: "Mystery",
      description: "A psychological thriller about a woman who shoots her husband and then refuses to speak.",
      coverImage: "mysterious silhouette",
      publishedYear: 2019,
      available: false,
      rating: 4.3
    }
  ];

  const toggleReadingList = (bookId: string) => {
    setReadingList(prev =>
      prev.includes(bookId)
        ? prev.filter(id => id !== bookId)
        : [...prev, bookId]
    );
  };

  const filteredBooks = books.filter(book =>
    book.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
    book.author.toLowerCase().includes(searchQuery.toLowerCase()) ||
    book.category.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const readingListBooks = books.filter(book => readingList.includes(book.id));

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Header */}
      <header className="bg-white border-b sticky top-0 z-10">
        <div className="container mx-auto px-4 py-4">
          <div className="flex items-center justify-between mb-4">
            <div className="flex items-center gap-3">
              <Library className="w-8 h-8 text-blue-600" />
              <h1>Digital Library</h1>
              <h1 style={{color:'red'}}>Admin panel</h1>
            </div>
            <div className="flex items-center gap-2 text-gray-600">
              <BookMarked className="w-5 h-5" />
              <span>{readingList.length} in reading list</span>
            </div>
          </div>
          
          <div className="relative">
            <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
            <Input
              type="text"
              placeholder="Search books, authors, or categories..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pl-10"
            />
          </div>
        </div>
      </header>

      {/* Main Content */}
      <main className="container mx-auto px-4 py-8">
        <Tabs defaultValue="catalog" className="w-full">
          <TabsList className="mb-6">
            <TabsTrigger value="catalog">
              <Library className="w-4 h-4 mr-2" />
              Catalog
            </TabsTrigger>
            <TabsTrigger value="add_book">
              <Trash />
              <Plus />
              <PenLine className="w-4 h-4 mr-2" />
              Add book
            </TabsTrigger>
          </TabsList>

          <TabsContent value="catalog">
            <BookCatalog
              books={filteredBooks}
              selectedBook={selectedBook}
              onSelectBook={setSelectedBook}
              readingList={readingList}
              onToggleReadingList={toggleReadingList}
            />
          </TabsContent>

          <TabsContent value="add_book">
            {/* <ReadingList
              books={readingListBooks}
              selectedBook={selectedBook}
              onSelectBook={setSelectedBook}
              onRemoveFromList={toggleReadingList}
            /> */}
            <AddBook
            />
          </TabsContent>
        </Tabs>
      </main>

      {/* Book Details Modal */}
      {selectedBook && (
        <BookDetails
          book={selectedBook}
          isInReadingList={readingList.includes(selectedBook.id)}
          onClose={() => setSelectedBook(null)}
          onToggleReadingList={toggleReadingList}
        />
      )}
    </div>
  );
}
