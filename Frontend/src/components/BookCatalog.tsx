import { Book } from "../App";
import { BookCard } from "./BookCard";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "./ui/select";
import { useState } from "react";

interface BookCatalogProps {
  books: Book[];
  selectedBook: Book | null;
  onSelectBook: (book: Book) => void;
  readingList: string[];
  onToggleReadingList: (bookId: string) => void;
}

export function BookCatalog({
  books,
  selectedBook,
  onSelectBook,
  readingList,
  onToggleReadingList
}: BookCatalogProps) {
  const [categoryFilter, setCategoryFilter] = useState<string>("all");
  const [availabilityFilter, setAvailabilityFilter] = useState<string>("all");

  const categories = ["all", ...Array.from(new Set(books.map(book => book.category)))];

  const filteredBooks = books.filter(book => {
    const categoryMatch = categoryFilter === "all" || book.category === categoryFilter;
    const availabilityMatch = 
      availabilityFilter === "all" ||
      (availabilityFilter === "available" && book.available) ||
      (availabilityFilter === "unavailable" && !book.available);
    
    return categoryMatch && availabilityMatch;
  });

  return (
    <div>
      {/* Filters */}
      <div className="flex gap-4 mb-6">
        <div className="flex-1">
          <Select value={categoryFilter} onValueChange={setCategoryFilter}>
            <SelectTrigger>
              <SelectValue placeholder="Select category" />
            </SelectTrigger>
            <SelectContent>
              {categories.map(category => (
                <SelectItem key={category} value={category}>
                  {category === "all" ? "All Categories" : category}
                </SelectItem>
              ))}
            </SelectContent>
          </Select>
        </div>

        <div className="flex-1">
          <Select value={availabilityFilter} onValueChange={setAvailabilityFilter}>
            <SelectTrigger>
              <SelectValue placeholder="Availability" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">All Books</SelectItem>
              <SelectItem value="available">Available</SelectItem>
              <SelectItem value="unavailable">Checked Out</SelectItem>
            </SelectContent>
          </Select>
        </div>
      </div>

      {/* Book Grid */}
      {filteredBooks.length === 0 ? (
        <div className="text-center py-12 text-gray-500">
          <p>No books found matching your criteria.</p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          {filteredBooks.map(book => (
            <BookCard
              key={book.id}
              book={book}
              isInReadingList={readingList.includes(book.id)}
              onSelectBook={onSelectBook}
              onToggleReadingList={onToggleReadingList}
            />
          ))}
        </div>
      )}
    </div>
  );
}
