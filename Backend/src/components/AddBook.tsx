// FormulaireShadcn.tsx
import { z } from "zod"
import { useForm } from "react-hook-form"
import { zodResolver } from "@hookform/resolvers/zod"

import {
  Form,
  FormField,
  FormItem,
  FormLabel,
  FormControl,
  FormMessage,
} from "./ui/form"

import { Input } from "./ui/input"
import { Button } from "./ui/button"
import { Book } from "../App"

interface AddBookProps {
  books?: Book;
  selectedBook?: Book | null;
  onSelectBook?: (book: Book) => void;
  onRemoveFromList?: (bookId: string) => void;
}

// Schema Zod complet pour Book
const schema = z.object({
  title: z.string().min(2),
  authors: z.string().min(2),
  description: z.string().min(10),
  coverImage: z.string().optional(),
  publishedYear: z.number().int().min(1000).max(new Date().getFullYear()),
  available: z.boolean(),
  rating: z.number().min(0).max(5).optional(),
  category: z.string().optional(),
})

export default function AddBook({ books, selectedBook, onSelectBook, onRemoveFromList }: AddBookProps) {
  const form = useForm<Book>({
    resolver: zodResolver(schema),
    defaultValues: {
      title: books?.title || "",
      authors: books?.author || "",
      description: books?.description || "",
      coverImage: books?.coverImage || "",
      publishedYear: books?.publishedYear || new Date().getFullYear(),
      available: books?.available || false,
      rating: books?.rating || 0,
      category: books?.category || "",
    },
  })

  function onSubmit(values: Book) {
    console.log("Données :", values)
    // Ici tu peux appeler un callback pour envoyer le livre
    if (onSelectBook) onSelectBook(values)
  }

  return (
    <Form {...form}>
      <form onSubmit={form.handleSubmit(onSubmit)} className="flex flex-col items-center w-400   justify-center gap-6">
        {/* <form className="flex flex-col items-center justify-center gap-6"> */}

        <FormField
          control={form.control}
          name="title"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Titre</FormLabel>
              <FormControl>
                <Input className="w-80 p-2" placeholder="Le Titre du livre" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="authors"
          render={({ field }: { field: any }) => (
            <FormItem>
              <FormLabel>Auteur</FormLabel>
              <FormControl>
                <Input className="w-80 p-2" placeholder="Entrez le nom de l'auteur" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="description"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Description</FormLabel>
              <FormControl>
                <Input
                  className="w-96" // largeur fixe, ou "w-full" pour pleine largeur
                  placeholder="Description du livre (min 10 caractères)"
                  {...field}
                />
              </FormControl>

              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="coverImage"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Cover Image</FormLabel>
              <FormControl>
                <Input className="w-80 p-2" placeholder="Nom de l'image de couverture" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="publishedYear"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Année de publication</FormLabel>
              <FormControl>
                <Input type="number" {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="available"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Disponible</FormLabel>
              <FormControl>
                <input type="checkbox" {...field} checked={field.value} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="rating"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Note</FormLabel>
              <FormControl>
                <Input type="number" maxLength={2} max={5} min={0} {...field} />
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <FormField
          control={form.control}
          name="category"
          render={({ field }) => (
            <FormItem>
              <FormLabel>Catégorie</FormLabel>
              <FormControl>
                <select {...field}>
                  <option value="">Sélectionner</option>
                  <option value="Fantasy">Fantasy</option>
                  <option value="Sci-Fi">Sci-Fi</option>
                  <option value="Romance">Romance</option>
                  <option value="Horror">Horror</option>
                  <option value="Non-Fiction">Non-Fiction</option>
                </select>
              </FormControl>
              <FormMessage />
            </FormItem>
          )}
        />
        <Button type="submit">Envoyer</Button>
      </form>
    </Form>
  )
}
