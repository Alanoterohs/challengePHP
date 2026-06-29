package com.example.blogbonus;

import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.RestController;

@RestController
public class PostSummaryController {
    @GetMapping("/api/posts/{id}/summary")
    public PostSummaryResponse summary(@PathVariable Long id) {
        return new PostSummaryResponse(
            id,
            "This is a minimal Spring Boot summary endpoint.",
            "spring-boot-bonus"
        );
    }
}
