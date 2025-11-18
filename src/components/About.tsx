import { Camera, Video, Palette, Award } from "lucide-react";

const About = () => {
  return (
    <section id="about" className="relative py-24 px-4">
      <div className="container mx-auto max-w-6xl">
        <h2 className="mb-16 text-center text-5xl font-bold md:text-6xl">
          About Me
        </h2>

        <div className="grid gap-12 md:grid-cols-2">
          {/* Introduction */}
          <div className="space-y-6">
            <div className="rounded-2xl bg-card p-8 smooth-transition hover:shadow-glow">
              <h3 className="mb-4 text-2xl font-semibold text-primary">Who I Am</h3>
              <p className="leading-relaxed text-muted-foreground">
                I am a Photographer, Videographer, and Content Creator specializing in candid, portrait, event, and scenery photography. My passion lies in capturing visually compelling moments filled with emotion, color, and storytelling.
              </p>
            </div>

            <div className="rounded-2xl bg-card p-8 smooth-transition hover:shadow-blue-glow">
              <h3 className="mb-4 text-2xl font-semibold text-secondary">My Journey</h3>
              <p className="leading-relaxed text-muted-foreground">
                Photography has inspired me since childhood, and over the years I've built strong creative experience through event coverage, workshops, and design work. I have conducted workshops for my college juniors on photography, videography, and editing tools. I have been actively involved in my college media activities, productively serving as Publicity Head and Media Head—handling event coverage, promotions, and professional-level content creation.
              </p>
            </div>
          </div>

          {/* Skills & Expertise */}
          <div className="space-y-6">
            <div className="rounded-2xl bg-card p-8">
              <h3 className="mb-6 text-2xl font-semibold">Skills & Expertise</h3>
              <div className="space-y-4">
                <div className="flex items-start gap-3">
                  <Camera className="mt-1 h-5 w-5 text-primary" />
                  <div>
                    <p className="font-medium">Photography</p>
                    <p className="text-sm text-muted-foreground">Portrait, Events, Travel, Fashion, Creative</p>
                  </div>
                </div>
                <div className="flex items-start gap-3">
                  <Video className="mt-1 h-5 w-5 text-secondary" />
                  <div>
                    <p className="font-medium">Videography</p>
                    <p className="text-sm text-muted-foreground">Shooting, Editing, Storytelling</p>
                  </div>
                </div>
                <div className="flex items-start gap-3">
                  <Palette className="mt-1 h-5 w-5 text-accent" />
                  <div>
                    <p className="font-medium">Software</p>
                    <p className="text-sm text-muted-foreground">Adobe Premiere Pro, After Effects, Lightroom, CapCut, Canva, Figma</p>
                  </div>
                </div>
                <div className="flex items-start gap-3">
                  <Award className="mt-1 h-5 w-5 text-primary" />
                  <div>
                    <p className="font-medium">Gear</p>
                    <p className="text-sm text-muted-foreground">Sony Alpha Series, lenses, accessories</p>
                  </div>
                </div>
              </div>
            </div>

            <div className="rounded-2xl bg-card p-8">
              <h3 className="mb-4 text-2xl font-semibold">My Approach</h3>
              <p className="leading-relaxed text-muted-foreground">
                My work is driven by creativity, inspiration, and visual storytelling. Lighting, color balance, smooth transitions, and minimalism make my style distinctive and cinematic.
              </p>
            </div>
          </div>
        </div>

        {/* Professional Work */}
        <div className="mt-12 rounded-2xl bg-gradient-to-br from-primary/10 to-secondary/10 p-8">
          <h3 className="mb-6 text-2xl font-semibold">Professional Work & Achievements</h3>
          <div className="grid gap-4 md:grid-cols-2">
            <div className="flex items-center gap-3">
              <div className="h-2 w-2 rounded-full bg-primary" />
              <p className="text-muted-foreground">Conducted workshops on photography, videography, and editing</p>
            </div>
            <div className="flex items-center gap-3">
              <div className="h-2 w-2 rounded-full bg-secondary" />
              <p className="text-muted-foreground">Covered concerts, DJ events, birthdays, and cultural programs</p>
            </div>
            <div className="flex items-center gap-3">
              <div className="h-2 w-2 rounded-full bg-primary" />
              <p className="text-muted-foreground">Worked with college media team</p>
            </div>
            <div className="flex items-center gap-3">
              <div className="h-2 w-2 rounded-full bg-secondary" />
              <p className="text-muted-foreground">Technical fest coverage, cultural fest coverage, publicity coverage</p>
            </div>
          </div>
        </div>

        {/* What Clients Can Expect */}
        <div className="mt-12 text-center">
          <h3 className="mb-6 text-2xl font-semibold">What You Can Expect</h3>
          <div className="grid gap-6 md:grid-cols-3">
            <div className="rounded-xl bg-card p-6 smooth-transition hover:shadow-glow">
              <p className="font-medium">Quality, creativity, and professionalism</p>
            </div>
            <div className="rounded-xl bg-card p-6 smooth-transition hover:shadow-blue-glow">
              <p className="font-medium">Smooth workflow and clear communication</p>
            </div>
            <div className="rounded-xl bg-card p-6 smooth-transition hover:shadow-glow">
              <p className="font-medium">Flexible collaboration</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default About;
