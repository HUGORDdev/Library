import { Book } from "../App";
import { Card, CardContent } from "./ui/card";
import { Button } from "./ui/button";
import { Badge } from "./ui/badge";
import { X, Eye, Star } from "lucide-react";
import { ImageWithFallback } from "./figma/ImageWithFallback";
import { useEffect, useState } from "react";

interface ReadingListProps {
  books: Book[];
  selectedBook: Book | null;
  onSelectBook: (book: Book) => void;
  onRemoveFromList: (bookId: string) => void;
}

export function ReadingList({
  books,
  selectedBook,
  onSelectBook,
  onRemoveFromList
}: ReadingListProps) {
  if (books.length === 0) {
    return (
      <div className="text-center py-12 text-gray-500">
        <p>Your reading list is empty.</p>
        <p className="text-sm mt-2">Add books from the catalog to get started!</p>
      </div>
    );
  }

  return (
    <div className="space-y-4">
      {books.map(book => (
        <ReadingListItem
          key={book.id}
          book={book}
          onSelectBook={onSelectBook}
          onRemoveFromList={onRemoveFromList}
        />
      ))}
    </div>
  );
}

interface ReadingListItemProps {
  book: Book;
  onSelectBook: (book: Book) => void;
  onRemoveFromList: (bookId: string) => void;
}

function ReadingListItem({ book, onSelectBook, onRemoveFromList }: ReadingListItemProps) {
  const [imageUrl, setImageUrl] = useState<string>("");

  useEffect(() => {
    setImageUrl(`https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=600&fit=crop`);
  }, [book.coverImage]);

  return (
    <Card>
      <CardContent className="p-4">
        <div className="flex gap-4">
          {/* Book Cover */}
          <div className="w-24 h-32 shrink-0 overflow-hidden rounded bg-gray-200">
            <ImageWithFallback
              src={imageUrl}
              alt={book.title}
              className="w-full h-full object-cover"
            />
          </div>

          {/* Book Info */}
          <div className="flex-1 min-w-0">
            <div className="flex items-start justify-between gap-4 mb-2">
              <div className="flex-1 min-w-0">
                <h3 className="mb-1">{book.title}</h3>
                <p className="text-gray-600">{book.author}</p>
              </div>
              
              <Button
                variant="ghost"
                size="icon"
                onClick={() => onRemoveFromList(book.id)}
                className="shrink-0"
              >
                <X className="w-4 h-4" />
              </Button>
            </div>

            <div className="flex items-center gap-2 mb-2">
              <Badge variant="outline">{book.category}</Badge>
              <div className="flex items-center gap-1 text-yellow-500">
                <Star className="w-4 h-4 fill-current" />
                <span className="text-gray-700">{book.rating}</span>
              </div>
            </div>

            <p className="text-gray-600 mb-3 line-clamp-2">{book.description}</p>

            <Button
              variant="outline"
              size="sm"
              onClick={() => onSelectBook(book)}
            >
              <Eye className="w-4 h-4 mr-2" />
              View Details
            </Button>
          </div>
        </div>
      </CardContent>
    </Card>
  );
}
