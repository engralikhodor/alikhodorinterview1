package com.interview.AliKhodorInterview;

import org.jsoup.Jsoup;
import org.jsoup.nodes.Document;
import org.springframework.stereotype.Service;
import java.io.IOException;

@Service
public class BaseScraper {

    // Spoof a real browser User-Agent so we don't get blocked

//    desktop
//    private static final String USER_AGENT = "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36";

    // mobile
    private static final String USER_AGENT =
            "Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1";

    /**
     * Fetches the raw HTML from a URL with safety checks.
     */
    public Document scrape(String url) {
        try {
            // Add a small random delay if looping (simulates human behavior)
            // Thread.sleep(500);

            System.out.println("Fetching: " + url);

            return Jsoup.connect(url)
                    // "Mask": Look like Chrome on Windows
                    .userAgent("Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36")

                    // "Secret Handshake": Headers that prove you are a browser
                    .header("Accept", "text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8")
                    .header("Accept-Language", "en-US,en;q=0.5")
                    .header("Accept-Encoding", "gzip, deflate, br")
                    .header("Connection", "keep-alive")
                    .header("Upgrade-Insecure-Requests", "1")
                    .header("Sec-Fetch-Dest", "document")
                    .header("Sec-Fetch-Mode", "navigate")
                    .header("Sec-Fetch-Site", "none")
                    .header("Sec-Fetch-User", "?1")
                    .header("Referer", "https://www.google.com/") // Pretend we came from Google

                    .timeout(10000)
                    .ignoreHttpErrors(true) // Don't crash on 403/404
                    .get();

        } catch (IOException e) {
            System.err.println("Failed to scrape " + url + ": " + e.getMessage());
            return null; // Handle null in your controller!
        }
    }
}
