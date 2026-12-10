# Smart Technologies — Typography Guidelines

**Design System:** Administration Foundation  
**Version:** 1.0  
**Status:** Proposed for adoption

## 1. Typeface selection

**Primary typeface: Instrument Sans**

Instrument Sans is the standard typeface for the Smart Technologies administration interface.

It will be used consistently across:
- Application navigation.
- Page titles and headings.
- Body text and descriptions.
- Forms and input fields.
- Buttons and interactive elements.
- Data tables and reports.
- Dashboard metrics.
- Notifications and system messages.

We will use one typeface throughout the application to maintain visual consistency and avoid unnecessary typographic complexity.

## 2. Font weights

The following four weights will form the standard typography system:

| Weight  | CSS value   | Application 								 |
|---------|------------:|--------------------------------------------|
| Regular | 400         | Body text, descriptions and normal content |
| Medium  | 500         | Navigation, labels and controls            |
| Semibold| 600         | Section headings, card titles and emphasis |
| Bold    | 700 	    | Page titles and prominent headings         |

Other weights are not part of the default interface specification.

## 3. Typography scale

| Element 	  		| Font size | Weight | Line height |
|-------------------|----------:|-------:|------------:|
| Page title 		| 24–28px 	| 700 	 | 1.25 	   |
| Section heading   | 18–20px 	| 600 	 | 1.4         |
| Card heading 		| 16px 		| 600 	 | 1.5 		   |
| Body text 		| 14–16px 	| 400 	 | 1.5 		   |
| Navigation 		| 14px 		| 500 	 | 1.4 		   |
| Form labels 		| 13–14px 	| 500 	 | 1.4 		   |
| Input text 		| 14px 		| 400 	 | 1.5 		   |
| Table content 	| 14px 		| 400 	 | 1.5 		   |
| Supporting text 	| 12–13px 	| 400 	 | 1.4 		   |
| Dashboard metrics | 28–32px 	| 600 	 | 1.2 		   |

These sizes provide a consistent hierarchy while keeping information-dense administration interfaces readable.

## 4. Typography behaviour

### Headings
- Use sentence case by default.
- Maintain a clear distinction between page titles and section headings.
- Avoid excessive bolding.
- Use consistent spacing between headings and their content.

### Body text
- Use Regular 400.
- Prefer short, readable descriptions.
- Maintain consistent line spacing.
- Use the standard text colour appropriate to the active theme.

### Navigation
- Use Medium 500.
- Maintain consistent font size across navigation groups.
- Use colour, background and weight to communicate the active navigation state.

### Forms
- Labels use Medium 500.
- Input values use Regular 400.
- Helper text and validation messages use 12–13px.
- Keep labels and inputs visually distinct.

### Numbers and financial data
- Use tabular numerals for figures that need vertical alignment.
- Use consistent decimal precision and currency formatting.
- Use the slashed-zero OpenType feature where appropriate for technical identifiers.

## 5. Font usage across themes

The same Instrument Sans typeface and typography scale apply to both themes.

**Light theme**
- Dark text on white or light-neutral backgrounds.
- Brand teal for links and active navigation.
- Brand red for primary actions and emphasis.

**Dark theme**
- Light text on charcoal and dark-neutral backgrounds.
- Brand teal for links and active navigation.
- Brand red for primary actions and emphasis.

Theme changes must not alter the typography family, font weights or hierarchy.

## 6. Branding and logo

The Smart Technologies logo retains its original lettering and artwork.

Inter is the interface typeface; it does not replace or recreate the typography embedded in the logo.

The logo should be displayed as an approved image asset with appropriate contrast against its background.

## 7. Technical implementation

- Use the Instrument Sans font family through an online font service.
- Do not download or self-host font files.
- Include the appropriate system font fallback stack.
- Configure the font centrally in the application's CSS and Tailwind theme.
- Avoid assigning different font families to individual components.

## 8. Design decision

Instrument Sans is the approved primary typeface for the Smart Technologies Administration Foundation.

All reusable components and application layouts should follow this specification to ensure that future applications built on the foundation maintain a consistent visual identity.
