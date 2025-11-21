import { useState } from "react";
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs";
import firePerf1 from "@/assets/fire-performance-1.jpg";
import firePerf2 from "@/assets/fire-performance-2.jpg";
import portraitBw from "@/assets/portrait-bw.jpg";
import umbrellaBlue from "@/assets/umbrella-blue.jpg";
import djPerf1 from "@/assets/dj-performance.jpg";
import concertPerf1 from "@/assets/concert-performance.jpg";
import culturalRed from "@/assets/cultural-red.jpg";
import drumsBlue from "@/assets/drums-blue.jpg";
import templeSculpture from "@/assets/temple-sculpture.jpg";
import statueLight from "@/assets/statue-light.jpg";
import mountains from "@/assets/_DSC0539.jpg";
import djPerf2 from "@/assets/DJ.mp4";
import concertPerf2 from "@/assets/concert.mp4";
import artofculture from "@/assets/dance.mp4";
import workofteam from "@/assets/event.mp4";
import protectors from "@/assets/kalari.mp4";

const photographyImages = [
  { src: firePerf1, title: "Fire Performance", category: "Events" },
  { src: firePerf2, title: "Fire Dance", category: "Events" },
  { src: portraitBw, title: "Portrait", category: "Portrait" },
  { src: umbrellaBlue, title: "Blue Moment", category: "Creative" },
  { src: culturalRed, title: "Cultural Heritage", category: "Events" },
  { src: templeSculpture, title: "Temple Architecture", category: "Travel" },
  { src: statueLight, title: "Sacred Light", category: "Travel" },
  { src: drumsBlue, title: "Rhythm & Light", category: "Events" },
  { src: mountains, title: "Nature", category: "Travel" },
  { src: djPerf, title: "DJ Performance", category: "Events" },
  { src: concertPerf, title: "Live Concert", category: "Events" },
  { src: firePerf1, title: "Fire Show Coverage", category: "Events" },
];

const videographyImages = [
  { src: djPerf2, title: "DJ Performance", category: "Events" },
  { src: concertPerf2, title: "Live Concert", category: "Events" },
  { src: artofculture, title: "Dance", category: "Events" },
  { src: workofteam, title: "Dragon", category: "Events" },
  { src: protectors, title: "Kalaripayattu", category: "Events" },
];

const Portfolio = () => {
  const [selectedImage, setSelectedImage] = useState<string | null>(null);

  return (
    <section id="portfolio" className="relative py-24 px-4 bg-muted/20">
      <div className="container mx-auto max-w-7xl">
        <h2 className="mb-4 text-center text-5xl font-bold md:text-6xl">
          Portfolio
        </h2>
        <p className="mb-16 text-center text-xl text-muted-foreground">
          A collection of my visual stories
        </p>

        <Tabs defaultValue="photography" className="w-full">
          <TabsList className="mb-12 grid w-full max-w-md mx-auto grid-cols-3">
            <TabsTrigger value="photography">Photography</TabsTrigger>
            <TabsTrigger value="videography">Videography</TabsTrigger>
            <TabsTrigger value="content">Content</TabsTrigger>
          </TabsList>

          <TabsContent value="photography" className="space-y-8">
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {photographyImages.map((image, index) => (
                <div
                  key={index}
                  className="group relative aspect-[4/5] overflow-hidden rounded-2xl cursor-pointer hover-lift"
                  onClick={() => setSelectedImage(image.src)}
                >
                  <img
                    src={image.src}
                    alt={image.title}
                    className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                    <div className="absolute bottom-0 left-0 right-0 p-6">
                      <p className="text-sm font-medium text-primary">{image.category}</p>
                      <h3 className="text-xl font-semibold">{image.title}</h3>
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </TabsContent>

          <TabsContent value="videography" className="space-y-8">
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
              {videographyImages.map((image, index) => (
                <div
                  key={index}
                  className="group relative aspect-video overflow-hidden rounded-2xl cursor-pointer hover-lift"
                  onClick={() => setSelectedImage(image.src)}
                >
                  <img
                    src={image.src}
                    alt={image.title}
                    className="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                    <div className="absolute bottom-0 left-0 right-0 p-6">
                      <p className="text-sm font-medium text-secondary">{image.category}</p>
                      <h3 className="text-xl font-semibold">{image.title}</h3>
                    </div>
                  </div>
                </div>
              ))}
            </div>
            <p className="text-center text-muted-foreground italic">
              Event coverage • DJ performances • Cultural programs • Live concerts
            </p>
          </TabsContent>

          <TabsContent value="content" className="space-y-8">
            <div className="grid gap-6 md:grid-cols-2">
              <div className="rounded-2xl bg-card p-8">
                <h3 className="mb-4 text-2xl font-semibold">Social Media Content</h3>
                <p className="text-muted-foreground leading-relaxed">
                  Creating engaging visual content for Instagram, YouTube, and other platforms. Specializing in event highlights, behind-the-scenes coverage, and promotional material.
                </p>
              </div>
              <div className="rounded-2xl bg-card p-8">
                <h3 className="mb-4 text-2xl font-semibold">Event Documentation</h3>
                <p className="text-muted-foreground leading-relaxed">
                  Comprehensive coverage of technical fests, cultural programs, concerts, and special events with professional editing and post-production.
                </p>
              </div>
            </div>
          </TabsContent>
        </Tabs>
      </div>

      {/* Lightbox Modal */}
      {selectedImage && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-background/95 p-4 cursor-pointer animate-fade-in"
          onClick={() => setSelectedImage(null)}
        >
          <img
            src={selectedImage}
            alt="Full view"
            className="max-h-[90vh] max-w-[90vw] object-contain rounded-lg"
          />
        </div>
      )}
    </section>
  );
};

export default Portfolio;
