import { Book } from "../App";
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription } from "./ui/dialog";
import { Button } from "./ui/button";
import { Badge } from "./ui/badge";
import { BookMarked, Star, Calendar, Hash } from "lucide-react";
import { ImageWithFallback } from "./figma/ImageWithFallback";
import { useEffect, useState } from "react";

interface BookDetailsProps {
  book: Book;
  isInReadingList: boolean;
  onClose: () => void;
  onToggleReadingList: (bookId: string) => void;
}

export function BookDetails({
  book,
  isInReadingList,
  onClose,
  onToggleReadingList
}: BookDetailsProps) {
  const [imageUrl, setImageUrl] = useState<string>("");

  useEffect(() => {
    setImageUrl(`https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400&h=600&fit=crop`);
  }, [book.coverImage]);

  return (
    <Dialog open={true} onOpenChange={onClose}>
      <DialogContent className="max-w-2xl max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>{book.title}</DialogTitle>
          <DialogDescription>by {book.author}</DialogDescription>
        </DialogHeader>

        <div className="grid md:grid-cols-2 gap-6">
          {/* Book Cover */}
          <div className="aspect-[3/4] overflow-hidden rounded-lg bg-gray-200">
            <ImageWithFallback
              src={imageUrl}
              alt={book.title}
              className="w-full h-full object-cover"
            />
          </div>

          {/* Book Info */}
          <div className="space-y-4">
            <div className="flex items-center gap-2">
              <Badge>{book.category}</Badge>
              <Badge variant={book.available ? "default" : "secondary"}>
                {book.available ? "Available" : "Checked Out"}
              </Badge>
            </div>

            <div className="flex items-center gap-1 text-yellow-500">
              <Star className="w-5 h-5 fill-current" />
              <span className="text-gray-900">{book.rating} / 5.0</span>
            </div>

            <div className="space-y-2">
              <div className="flex items-center gap-2 text-gray-600">
                <Calendar className="w-4 h-4" />
                <span>Published: {book.publishedYear}</span>
              </div>
              
              <div className="flex items-center gap-2 text-gray-600">
                <Hash className="w-4 h-4" />
                <span>ISBN: {book.isbn}</span>
              </div>
            </div>

            <div>
              <h4 className="mb-2">Description</h4>
              <p className="text-gray-600">{book.description}</p>
            </div>

            <div className="flex gap-2">
              <Button
                variant={isInReadingList ? "default" : "outline"}
                className="flex-1"
                onClick={() => onToggleReadingList(book.id)}
              >
                <BookMarked className={`w-4 h-4 mr-2 ${isInReadingList ? "fill-current" : ""}`} />
                {isInReadingList ? "In Reading List" : "Add to Reading List"}
              </Button>
            </div>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}
