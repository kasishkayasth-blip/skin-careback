from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.enum.text import PP_ALIGN

def create_ppt():
    prs = Presentation()

    # Slide 1: Title
    slide = prs.slides.add_slide(prs.slide_layouts[0])
    title = slide.shapes.title
    subtitle = slide.placeholders[1]
    title.text = "DAILYGLOW"
    subtitle.text = "Premium Skincare E-commerce Solution\nDeveloped By: Kasish Kayasth (B.C.A. Sem-VI)\nCollege: CASPS Chikhli"

    # Slide 2: Technologies
    slide = prs.slides.add_slide(prs.slide_layouts[1])
    slide.shapes.title.text = "Technology Stack"
    content = slide.placeholders[1]
    content.text = "• Backend: PHP 8.0 & MySQL\n• Frontend: HTML5, CSS3, JavaScript (jQuery)\n• Emailing: PHPMailer SMTP Integration\n• Server: WAMP Stack"

    # Slide 3: ER Diagram
    slide = prs.slides.add_slide(prs.slide_layouts[5])
    slide.shapes.title.text = "Database Design (ERD)"
    try:
        slide.shapes.add_picture('documentation_assets/er_diagram.png', Inches(1.5), Inches(1.5), height=Inches(5))
    except:
        slide.shapes.add_textbox(Inches(1.5), Inches(1.5), Inches(5), Inches(1)).text = "[ER Diagram Image Missing]"

    # Slide 4: DFD Level 0
    slide = prs.slides.add_slide(prs.slide_layouts[5])
    slide.shapes.title.text = "System Context (DFD Level 0)"
    try:
        slide.shapes.add_picture('documentation_assets/dfd_level0.png', Inches(1.5), Inches(1.5), height=Inches(5))
    except:
        slide.shapes.add_textbox(Inches(1.5), Inches(1.5), Inches(5), Inches(1)).text = "[DFD Level 0 Image Missing]"

    # Slide 5: DFD Level 1
    slide = prs.slides.add_slide(prs.slide_layouts[5])
    slide.shapes.title.text = "Process Flow (DFD Level 1)"
    try:
        slide.shapes.add_picture('documentation_assets/dfd_level1.png', Inches(1.5), Inches(1.5), height=Inches(5))
    except:
        slide.shapes.add_textbox(Inches(1.5), Inches(1.5), Inches(5), Inches(1)).text = "[DFD Level 1 Image Missing]"

    # Slide 6: DFD Level 2
    slide = prs.slides.add_slide(prs.slide_layouts[5])
    slide.shapes.title.text = "Checkout Logic (DFD Level 2)"
    try:
        slide.shapes.add_picture('documentation_assets/dfd_level2.png', Inches(1.5), Inches(1.5), height=Inches(5))
    except:
        slide.shapes.add_textbox(Inches(1.5), Inches(1.5), Inches(5), Inches(1)).text = "[DFD Level 2 Image Missing]"

    # Slide 7: Unique Features
    slide = prs.slides.add_slide(prs.slide_layouts[1])
    slide.shapes.title.text = "Key System Highlights"
    content = slide.placeholders[1]
    content.text = "• Amazon-style Order History with Product Images\n• Automated Invoices & Welcome Emails via PHPMailer\n• Secure Admin Dashboard for Inventory Management\n• Premium Video Background & Multi-Category UI"

    # Slide 8: Conclusion
    slide = prs.slides.add_slide(prs.slide_layouts[0])
    slide.shapes.title.text = "THANK YOU!"
    slide.placeholders[1].text = "Contact: Kasish Kayasth\nEmail: kasishkayasth@gmail.com"

    prs.save('DailyGlow_Project_Presentation.pptx')
    print("PPTX generated successfully: DailyGlow_Project_Presentation.pptx")

if __name__ == "__main__":
    create_ppt()
