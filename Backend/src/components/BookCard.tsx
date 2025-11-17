import { Book } from "../App";
import { Card, CardContent, CardFooter } from "./ui/card";
import { Button } from "./ui/button";
import { Badge } from "./ui/badge";
import { BookMarked, Star, Eye } from "lucide-react";
import { ImageWithFallback } from "./figma/ImageWithFallback";
import { useEffect, useState } from "react";
import { unsplash_tool } from "./unsplash-placeholder";

interface BookCardProps {
  book: Book;
  isInReadingList: boolean;
  onSelectBook: (book: Book) => void;
  onToggleReadingList: (bookId: string) => void;
}

export function BookCard({
  book,
  isInReadingList,
  onSelectBook,
  onToggleReadingList
}: BookCardProps) {
  const [imageUrl, setImageUrl] = useState<string>("");

  useEffect(() => {
    // This is a placeholder - in a real app, you'd fetch actual book covers
    setImageUrl(`https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=600&fit=crop`);
  }, [book.coverImage]);

  return (
    <Card className="overflow-hidden hover:shadow-lg transition-shadow cursor-pointer group flex-row justify-between">
      {/* <ImageWithFallback
          src={imageUrl}
          alt={book.title}
          className="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
        /> */}
      <div style={{ width: '100px', height: '100%' }} className=" overflow-hidden bg-gray-200 relative">
        <img
          src={imageUrl}
          alt={book.title}
          className="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
        />
        {!book.available && (
          <div className="absolute inset-0 bg-black/50 flex items-center justify-center">
            <Badge variant="secondary">Checked Out</Badge>
          </div>
        )}
      </div>



      <CardContent className="p-4">
        <div className="flex items-start justify-between gap-2 mb-2">
          <h3 className="line-clamp-2">{book.title}</h3>
          <Badge variant="outline" className="shrink-0">{book.category}</Badge>
        </div>

        <p className="text-gray-600 mb-2">{book.author}</p>

        <div className="flex items-center gap-1 text-yellow-500 mb-2">
          <Star className="w-4 h-4 fill-current" />
          <span className="text-gray-700">{book.rating}</span>
        </div>

        <p className="text-gray-600 line-clamp-2">{book.description}</p>
      </CardContent>

      <CardFooter className="p-4 pt-0 flex gap-2">
        <Button
          variant="outline"
          className="flex-1"
          onClick={() => onSelectBook(book)}
        >
          <Eye className="w-4 h-4 mr-2" />
          View Details
        </Button>

        <Button
          variant={isInReadingList ? "default" : "outline"}
          size="icon"
          onClick={() => onToggleReadingList(book.id)}
        >
          <BookMarked className={`w-4 h-4 ${isInReadingList ? "fill-current" : ""}`} />
        </Button>
      </CardFooter>
    </Card>
  );
}
