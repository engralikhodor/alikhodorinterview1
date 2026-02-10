package com.interview.AliKhodorInterview;

import dev.langchain4j.service.spring.AiService;
import dev.langchain4j.service.SystemMessage;
import dev.langchain4j.service.UserMessage;

@AiService
public interface AiAssistant {
    @SystemMessage("You are a financial analyst. Summarize the following text into 3 bullet points.")
    String analyze(@UserMessage String rawText);
}
