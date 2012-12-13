<div style="margin:10px">
<h2>HIRE THE WORLD ENTERPRISES INC. ASSIGNMENT OF INTEREST AGREEMENT ADDENDUM:</h2>

<p>
  This Assignment of Interest Agreement (“Assignment”) is made by the undersigned (the “Designer”) and is effective as of the date the Employer selects a winning Design Concept from a Design Contest through hiretheworld.com (the “Site”). For clarity, Hire the World Enterprises Inc. (“HTW”) is not a party to this Assignment. This Assignment is for the purpose of confirming and granting to the Employer rights in the winning Design Concept. All capitalized terms used in this Assignment, unless otherwise defined herein, shall have the meanings for such capitalized terms as set out in the Terms of Service last updated on December 6th, 2012.
</p>
<p>For good and valuable consideration, the receipt of which is hereby acknowledged:</p>
<ol>
  <li>
    A “<strong>Design Concept</strong>” is any Design made by a Designer in a Design Contest prior to execution of this Assignment and for which the Employer pays to the Designer (or has in good faith made available for payment pending the Designer’s completion of HTW’s payment requirements) a fee that is delivered by HTW.  A “<strong>Design</strong>” means any and all designs (including, but not limited to, designs for logos, websites, business cards, book covers, and packaging), drawings, sketches, graphics, images, photographs, video, technical data, notes, know how, firmware, software, source code, data, suggestions, works of authorship, material, information, work, or product submitted by the Designer via the Site in connection with a Design Contest, and any ideas, improvements, or inventions that are embodied in them.
  </li>
  <li>
    The Designer hereby agrees that all rights in the Design Concepts shall be the sole and exclusive property of the Employer. The Designer hereby assigns, grants, transfers, and sets over to, and agrees to assign, grant, transfer, and set over to the Employer any and all intellectual property rights recognized by law (including any intellectual property rights protected through legislation such as that governing patents, copyrights and industrial designs) and includes, without limitation, all rights in any mark, design, trade mark, trade secret, trade dress, logo, slogan, invention, discovery, improvement, utility, copyright or industrial design and all rights of whatsoever nature in electronic data and software, in the Design Concepts. To the extent any rights in a Design Concept are not assignable, the Designer hereby grants all interest and agrees to grant all interest to the Employer under any and all such rights an irrevocable, paid-up, royalty free, perpetual, exclusive, sub-licensable (directly or indirectly through multiple tiers), transferable, and worldwide license to use and permit others to use such Design in any manner desired by the Employer without restriction or accounting to the Designer, including, without limitation, the right to make, have made, sell, offer for sale, use, rent, lease, import, copy, prepare derivative works, publicly display, publicly perform, and distribute all or any part of such Design and modifications and combinations thereof and to sublicense (directly or indirectly through multiple tiers) or transfer any and all such rights. Further, the Designer hereby waives and agrees to waive in favor of the Employer any moral right or other right of attribution that is contrary to the intent of a complete transfer of rights to the Employer in each Design Concept.
  </li>
  <li>
    The Designer agrees to promptly execute such documents and perform such acts as the Employer or HTW ay reasonably require to perfect the Employer’s entire right, title, and interest in and to each and every Design Concept.
  </li>
  <li>
    For all Designs that are not Design Concepts, the Designer grants and agrees to grant to the Employer a non-exclusive, perpetual, irrevocable, paid-up, royalty-free, right and license to use, reproduce, modify, adapt, translate, create derivative works of, and publish and distribute such Design and/or derivative works in any form, medium or technology, including the right, at the Employer’s sole discretion, to allow publication and redistribution by third parties, and the Designer waives in favour of the Employer any and all applicable moral or other rights contrary to such license.
  </li>
  <li>
    The Designer represents and warrants that the Designer is the sole and original author, designer, and inventor of each Design and that the Designer has not and shall not incorporate into any Design any material from any other person unless so specified by HTW. The Designer further represents and warrants that the Designs are and shall be free and clear of all liens, claims, encumbrances or demands of third parties, including without limitation intellectual property rights, and the Designer is not obligated to assign or transfer rights in such Designs to any other party. The Designer represents and warrants that the Designer is legally able and entitled under the laws of the Designer’s jurisdiction to enter into this Assignment and to grant to the Employer the rights described in this Assignment.
  </li>
  <li>
    This Assignment and all aspects of the relationship between the parties hereto shall be construed and enforced in accordance with and governed by the laws of the Province of British Columbia and the laws of Canada applicable therein, without regard to its conflict of laws provisions. The Designer hereby agrees to submit to the jurisdiction of the courts in the Province of British Columbia of any disputes regarding the subject matter of this Assignment. The application of the United Nations Convention on Contracts for the International Sale of Goods is expressly excluded. In the event that any provision of this Assignment is held to be unenforceable, such provision shall be reformed only to the extent necessary to make it enforceable, to the extent consistent with the intent of the parties as of the effective date. This Assignment may be delivered by facsimile or other means of electronic communication producing a printed copy which shall have the same effect as an original. In case of conflict between this Assignment and any earlier Contest assignments from the Designer to the Employer in respect of the Designer and the Design Concept, this Assignment shall govern to the extent of any conflict. The Employer can assign this Assignment without restriction, and all rights under this Assignment shall inure to the benefit of and be enforceable by the Employer’s successors and assigns. This Assignment is personal to the Designer and may not be assigned without the Employer’s written consent.
  </li>
</ol>

<p>
  This agreement is made on <?= date('M j, Y') ?> between <?= $project->owner()->_html->displayName() ?> ("The Employer") and <?= $project->winners($prize_rank)->entry()->designer()->_html->displayName(true, false) ?> ("The Designer").
</p>

<h3>Designer Contact Information:</h3>
<p>
  <?= $project->winners($prize_rank)->entry()->designer()->_html->displayName(true, false) ?>
  <br />
  <?= $project->winners($prize_rank)->entry()->designer()->_html->email_address ?>
  <br />
  <?= $project->winners($prize_rank)->entry()->designer()->address()->country()->_html->name ?>
</p>

<h3>Employer Contact Information:</h3>
<p>
  <?= $project->owner()->_html->displayName(true, false) ?>
  <br />
  <?= $project->owner()->_html->email_address ?>
  <br />
  <?= $project->owner()->address()->country()->_html->name ?>
</p>

<? if( isset($file) ): ?>
  <p>
    Graphical Representation of The Design is below:
    <br /><br />
    <img src="<?= $file ?>" />
  </p>
<? endif ?>
</div>
