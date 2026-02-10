package com.interview.AliKhodorInterview;
import org.jsoup.nodes.Document;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.RequestParam;
import org.springframework.web.bind.annotation.RestController;

@RestController
public class ScraperController
{
    private final BaseScraper scraper;
    private final AiAssistant aiAssistant;

    @Autowired
    public ScraperController(BaseScraper scraper, AiAssistant aiAssistant) {
        this.scraper = scraper;
        this.aiAssistant = aiAssistant;
    }

    @GetMapping("/analyze")
    public String analyzeUrl(@RequestParam String url) {
        // Scrape the URL
        Document doc = scraper.scrape(url);

        if (doc == null) {
            System.err.println("Scraping failed (doc is null)");
            return "Error: Could not scrape the website.";
        }
        System.out.println("Scraping successful. Title: " + doc.title());

        String rawText = doc.body().text(); // Extract Text (remove HTML tags) <=> Data Cleaning
        String safeText = rawText.length() > 4000 ? rawText.substring(0, 4000) : rawText; // If text is > 4000 chars, cut it (avoid OpenAI Token Limits)
        System.out.println("Sending " + safeText.length() + " chars to OpenAI...");

        try {
            String aiResponse = aiAssistant.analyze(safeText);  // send to AI
            System.out.println("OpenAI Response: " + aiResponse);
            return aiResponse;
        } catch (Exception e) {
            System.err.println("OpenAI Failed: " + e.getMessage());
            e.printStackTrace();
            return "Error calling OpenAI: " + e.getMessage();
        }
    }
}
